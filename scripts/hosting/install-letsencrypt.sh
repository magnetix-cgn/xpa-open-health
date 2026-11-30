#!/usr/bin/env bash
set -euo pipefail

# Run only through the committed local deploy-letsencrypt.sh release wrapper.
domain=$1; webroot=$2; email=$3; revision=$4
[[ $EUID == 0 ]] || { echo 'Root is required for Apache and Certbot.' >&2; exit 1; }
[[ "$domain" =~ ^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$ && "$domain" == *.* && "$domain" != *..* ]] || exit 64
[[ "$webroot" =~ ^/var/www/[a-zA-Z0-9_./-]+$ && "$webroot" != *..* && -d "$webroot" ]] || exit 64
[[ "$email" =~ ^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9.-]+$ ]] || exit 64
[[ "$revision" =~ ^[a-f0-9]{40}$ ]] || exit 64
command -v certbot >/dev/null
/usr/sbin/apache2ctl configtest
systemctl is-active --quiet certbot.timer || { echo 'Existing renewal timer must be active.' >&2; exit 1; }
[[ -f /etc/letsencrypt/options-ssl-apache.conf ]] || exit 1
state="/var/backups/hosting-hetzner/$domain"
mkdir -p "$state"
chmod 700 "$state"
exec 9>"$state/deploy.lock"
flock -n 9 || { echo 'Another TLS deployment is running.' >&2; exit 1; }
config="/etc/apache2/sites-available/$domain.conf"
ssl_config="/etc/apache2/sites-available/$domain-ssl.conf"
hook="/etc/letsencrypt/renewal-hooks/deploy/hosting-hetzner-$domain"
files=("$config" "$ssl_config" "$hook")
links=("/etc/apache2/sites-enabled/$domain.conf" "/etc/apache2/sites-enabled/$domain-ssl.conf")
for file in "${files[@]}"; do
    [[ ! -L "$file" ]] || { echo "Refusing symlink: $file" >&2; exit 1; }
    if [[ -e "$file" ]]; then
        marker="$state/$(basename "$file").sha256"
        [[ -f "$marker" && "$(sha256sum "$file" | cut -d ' ' -f 1)" == "$(cat "$marker")" ]] || { echo "Unmanaged or changed file: $file" >&2; exit 1; }
    fi
done
for link in "${links[@]}"; do
    if [[ -e "$link" || -L "$link" ]]; then
        [[ -L "$link" && "$(readlink -f "$link")" == "/etc/apache2/sites-available/$(basename "$link")" ]] || { echo "Unknown enabled site: $link" >&2; exit 1; }
    fi
done
backup=$(mktemp -d "$state/release-XXXXXXXX")
for file in "${files[@]}"; do
    [[ ! -e "$file" ]] || cp -p "$file" "$backup/$(basename "$file")"
done
for link in "${links[@]}"; do
    [[ ! -L "$link" ]] || touch "$backup/$(basename "$link").enabled"
done
rollback() {
    code=$?
    trap - EXIT
    if [[ $code != 0 ]]; then
        for file in "${files[@]}"; do
            if [[ -f "$backup/$(basename "$file")" ]]; then
                cp -p "$backup/$(basename "$file")" "$file"
            else
                rm -f -- "$file"
            fi
        done
        for link in "${links[@]}"; do
            if [[ -f "$backup/$(basename "$link").enabled" ]]; then
                ln -sfn "../sites-available/$(basename "$link")" "$link"
            else
                rm -f -- "$link"
            fi
        done
        /usr/sbin/apache2ctl configtest && systemctl reload apache2
        printf '%s revision=%s status=failed-configuration-restored\n' "$(date -u +%FT%TZ)" "$revision" >>"$state/deploy.log"
        echo 'TLS deployment failed; Apache configuration restored. Issued certificates, if any, are retained.' >&2
    fi
    exit "$code"
}
trap rollback EXIT
challenge=/var/lib/letsencrypt
mkdir -p "$challenge/.well-known/acme-challenge"
# Generate deployment configuration from the committed installer, never edit app source.
cat >"$config" <<HTTP
<VirtualHost *:80>
    ServerName $domain
    ServerAdmin $email
    DocumentRoot $webroot
    Alias /.well-known/acme-challenge/ $challenge/.well-known/acme-challenge/
    <Directory $challenge/.well-known/acme-challenge/>
        AllowOverride None
        Require all granted
    </Directory>
    <Directory $webroot>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
HTTP
chmod 644 "$config"
a2ensite "$domain.conf"
/usr/sbin/apache2ctl configtest
systemctl reload apache2
probe="hosting-hetzner-$(openssl rand -hex 12)"
printf '%s' "$probe" >"$challenge/.well-known/acme-challenge/$probe"
if ! actual=$(curl --fail --silent --show-error --max-time 20 "http://$domain/.well-known/acme-challenge/$probe"); then
    rm -f -- "$challenge/.well-known/acme-challenge/$probe"
    exit 1
fi
rm -f -- "$challenge/.well-known/acme-challenge/$probe"
[[ "$actual" == "$probe" ]] || { echo 'HTTP challenge did not reach this vhost.' >&2; exit 1; }
certbot certonly --webroot -w "$challenge" --cert-name "$domain" -d "$domain" \
    --server https://acme-v02.api.letsencrypt.org/directory \
    --non-interactive --agree-tos --email "$email" --keep-until-expiring
openssl x509 -in "/etc/letsencrypt/live/$domain/cert.pem" -noout -checkhost "$domain"
cat >"$ssl_config" <<HTTPS
<VirtualHost *:443>
    ServerName $domain
    ServerAdmin $email
    DocumentRoot $webroot
    <Directory $webroot>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    Include /etc/letsencrypt/options-ssl-apache.conf
    SSLCertificateFile /etc/letsencrypt/live/$domain/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/$domain/privkey.pem
</VirtualHost>
HTTPS
# Keep HTTP-01 reachable after enabling the HTTPS redirect.
sed -i "/<\/VirtualHost>/i\    RewriteEngine On\n    RewriteCond %{REQUEST_URI} !^/\\\\.well-known/acme-challenge/\n    RewriteRule ^ https://$domain%{REQUEST_URI} [END,NE,R=permanent]" "$config"
cat >"$hook" <<HOOK
#!/bin/sh
set -eu
if [ "\${RENEWED_LINEAGE:-}" != /etc/letsencrypt/live/$domain ]; then
    exit 0
fi
/usr/sbin/apache2ctl configtest
systemctl reload apache2
HOOK
chmod 644 "$ssl_config"
chmod 755 "$hook"
a2ensite "$domain-ssl.conf"
/usr/sbin/apache2ctl configtest
systemctl reload apache2
curl --silent --show-error --resolve "$domain:443:127.0.0.1" --max-time 30 --output /dev/null --write-out 'Local HTTPS status: %{http_code}\n' "https://$domain/"
for file in "${files[@]}"; do
    sha256sum "$file" | cut -d ' ' -f 1 >"$state/$(basename "$file").sha256"
done
printf '%s revision=%s status=https-installed\n' "$(date -u +%FT%TZ)" "$revision" >>"$state/deploy.log"
trap - EXIT
openssl x509 -in "/etc/letsencrypt/live/$domain/cert.pem" -noout -issuer -dates -ext subjectAltName
echo "HTTPS installed; renewal uses existing certbot.timer and $hook"
