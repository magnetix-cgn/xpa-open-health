#!/usr/bin/env bash
set -euo pipefail

# Execute as root remotely through the existing authorized root@ai SSH access.
root=$(git -C "$(dirname "${BASH_SOURCE[0]}")" rev-parse --show-toplevel)
cd "$root"
[[ -z "$(git status --porcelain)" ]] || { echo 'A clean application checkout is required.' >&2; exit 1; }
[[ "$(git branch --show-current)" == main ]] || exit 1
[[ "$(git remote get-url origin)" == https://github.com/magnetix-cgn/xpa-open-health.git ]] || exit 1
git fetch origin main
release=$(git rev-parse HEAD)
[[ "$release" == "$(git rev-parse origin/main)" ]] || { echo 'Push and review the exact release first.' >&2; exit 1; }
xvx_python=${XVX_PYTHON:-$root/../../xvx-venv/bin/python}
"$xvx_python" scripts/check-release.py
COMPOSER_DISABLE_NETWORK=1 composer install --no-dev --no-scripts --no-plugins --prefer-dist --no-interaction --no-progress
php scripts/check-app.php
php scripts/check-public-content.php
php scripts/check-newsletter.php
php scripts/check-seo.php
[[ -z "$(find vendor -type l -print -quit)" ]] || { echo 'Dependency artifact must contain no symbolic links.' >&2; exit 1; }
artifact=$(mktemp /tmp/xpa-vendor-XXXXXXXX.tar.gz)
remote_artifact=''
cleanup() {
    rm -f -- "$artifact"
    if [[ -n "$remote_artifact" ]]; then
        ssh -o BatchMode=yes root@ai "rm -f -- '$remote_artifact'" || true
    fi
}
trap cleanup EXIT
tar -czf "$artifact" vendor
artifact_sha=$(sha256sum "$artifact" | cut -d ' ' -f 1)
remote_artifact=$(ssh -o BatchMode=yes -o ConnectTimeout=15 root@ai 'umask 077; mktemp /var/tmp/xpa-vendor-XXXXXXXX.tar.gz')
[[ "$remote_artifact" =~ ^/var/tmp/xpa-vendor-[A-Za-z0-9]+\.tar\.gz$ ]] || exit 1
ssh -o BatchMode=yes root@ai "cat > '$remote_artifact'" < "$artifact"
git show "$release:scripts/install-release.sh" | ssh -o BatchMode=yes root@ai bash -s -- "$release" "$artifact_sha" "$remote_artifact"
echo "Application installed: $release. Verify dedicated HTTPS separately."
