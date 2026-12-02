#!/usr/bin/env bash
set -euo pipefail

# Execute as root only through the committed deploy-to-ai.sh wrapper.
[[ $EUID == 0 && $# == 3 ]] || exit 64
release=$1; artifact_sha=$2; artifact=$3
[[ "$release" =~ ^[a-f0-9]{40}$ && "$artifact_sha" =~ ^[a-f0-9]{64}$ ]] || exit 64
[[ "$artifact" =~ ^/var/tmp/xpa-vendor-[A-Za-z0-9]+\.tar\.gz$ && -f "$artifact" && ! -L "$artifact" ]] || exit 64
[[ "$(sha256sum "$artifact" | cut -d ' ' -f 1)" == "$artifact_sha" ]] || exit 1
exec 9>/run/lock/xpa-open-health-deploy.lock
flock -n 9 || { echo 'Another XPA release is running.' >&2; exit 1; }
umask 027
app=/var/www/xpa-open-health
origin=https://github.com/magnetix-cgn/xpa-open-health.git
if [[ ! -e "$app" ]]; then
    git clone --branch main --single-branch "$origin" "$app"
fi
[[ -d "$app/.git" && ! -L "$app" ]] || { echo 'Unmanaged application path.' >&2; exit 1; }
cd "$app"
[[ "$(git remote get-url origin)" == "$origin" && "$(git branch --show-current)" == main ]] || exit 1
[[ -z "$(git status --porcelain)" ]] || { echo 'Server checkout has changes; preserve and review.' >&2; exit 1; }
git fetch origin main
[[ "$(git rev-parse origin/main)" == "$release" ]] || { echo 'Remote release changed.' >&2; exit 1; }
previous=$(git rev-parse HEAD)
git merge-base --is-ancestor "$previous" "$release" || { echo 'Divergent server history.' >&2; exit 1; }
status=failed
finish() {
    printf '%s previous=%s target=%s dependencies=%s status=%s\n' "$(date -u +%FT%TZ)" "$previous" "$release" "$artifact_sha" "$status" >> .git/deploy.log
}
trap finish EXIT
git merge --ff-only "$release"
# All archive entries were produced from a dependency-only tree by the wrapper.
if tar -tzf "$artifact" | grep -Ev '^vendor(/|$)' | grep -q .; then exit 1; fi
if tar -tzf "$artifact" | grep -E '(^|/)\.\.(/|$)' | grep -q .; then exit 1; fi
tar -xzf "$artifact" --no-same-owner --no-same-permissions
export COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_DISABLE_NETWORK=1
composer install --no-dev --no-scripts --no-plugins --no-interaction --no-progress --optimize-autoloader
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [[ ! -e .env ]]; then
    cp .env.example .env
    php artisan key:generate --force
    chown root:www-data .env
    chmod 0440 .env
fi
[[ ! -L .env && "$(stat -c '%U:%G:%a' .env)" == root:www-data:440 ]] || { echo 'Review protected runtime environment permissions.' >&2; exit 1; }
chown -R root:www-data storage bootstrap/cache
find storage -type d -exec chmod 2770 {} +
find storage -type f -exec chmod 0660 {} +
chmod 0750 bootstrap/cache
find . -path './.git' -prune -o -path './storage' -prune -o -path './bootstrap/cache' -prune -o -name .env -prune -o -type d -exec chmod 0755 {} +
find . -path './.git' -prune -o -path './storage' -prune -o -path './bootstrap/cache' -prune -o -name .env -prune -o -type f -exec chmod 0644 {} +
php artisan package:discover --no-ansi
XPA_RELEASE="$release" php artisan config:cache --no-ansi
php artisan route:cache --no-ansi
chown -R root:www-data bootstrap/cache
find bootstrap/cache -type f -exec chmod 0640 {} +
runuser -u www-data -- php artisan view:cache --no-ansi
runuser -u www-data -- php scripts/check-app.php "$release"
runuser -u www-data -- php scripts/check-public-content.php
runuser -u www-data -- php scripts/check-newsletter.php
runuser -u www-data -- php scripts/check-seo.php
[[ -z "$(git status --porcelain)" ]] || { echo 'Unexpected source changes after release.' >&2; exit 1; }
status=application-verified
echo "XPA application verified: $release"
