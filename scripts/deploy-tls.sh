#!/usr/bin/env bash
set -euo pipefail

domain=${1:-xpa.htki.de}
[[ $# -le 1 ]] || { echo 'Usage: deploy-tls.sh [xpa.htki.de|xpa.eventhacker.de]' >&2; exit 64; }
case "$domain" in
    xpa.htki.de|xpa.eventhacker.de) ;;
    *) echo 'Unapproved XPA hostname.' >&2; exit 64 ;;
esac

# Execute as root remotely; reuse the established, unchanged XvX TLS installer.
root=$(git -C "$(dirname "${BASH_SOURCE[0]}")" rev-parse --show-toplevel)
cd "$root"
[[ -z "$(git status --porcelain)" && "$(git branch --show-current)" == main ]] || exit 1
[[ "$(git remote get-url origin)" == https://github.com/magnetix-cgn/xpa-open-health.git ]] || exit 1
git fetch origin main
release=$(git rev-parse HEAD)
[[ "$release" == "$(git rev-parse origin/main)" ]] || exit 1
xvx_python=${XVX_PYTHON:-$root/../../xvx-venv/bin/python}
"$xvx_python" scripts/check-release.py
application_release=$(ssh -o BatchMode=yes root@ai 'git -C /var/www/xpa-open-health rev-parse HEAD')
[[ "$application_release" =~ ^[a-f0-9]{40}$ ]] || exit 1
git merge-base --is-ancestor "$application_release" "$release" || { echo 'Unknown deployed XPA release.' >&2; exit 1; }
git show "$release:scripts/hosting/install-letsencrypt.sh" | ssh -o BatchMode=yes root@ai bash -s -- \
    "$domain" /var/www/xpa-open-health/public magnetix@eventhacker.de "$release"
actual=$(curl --fail --silent --show-error --location --max-redirs 1 --proto-redir '=https' --max-time 30 "https://$domain/health")
php -r '$h=json_decode($argv[1],true); exit(($h["service"]??null)==="xpa-open-health" && ($h["release"]??null)===$argv[2] ? 0 : 1);' "$actual" "$application_release"
echo "Public XPA HTTPS and exact application release verified: $application_release (TLS workflow $release)"
