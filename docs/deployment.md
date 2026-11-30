# XPA initial hosting release

The operator approved this dedicated setup on 30 November 2026. Source task:
https://github.com/magnetix-cgn/xpa-open-health/issues/1

This release provides the Laravel hosting bootstrap and a bilingual development
status page. Patient records, authentication, document upload and medical access
are unavailable. It does not complete the original patient-record application.
The public bootstrap routes are stateless and do not set session cookies.

## Fixed destination

- Repository: https://github.com/magnetix-cgn/xpa-open-health
- Existing SSH target: root@ai (Alpha India).
- Application: /var/www/xpa-open-health, branch main.
- Apache DocumentRoot: /var/www/xpa-open-health/public.
- Hostname: https://xpa.htki.de/
- Additional hostname approved on 30 November 2026: https://xpa.eventhacker.de/
- Release readback: https://xpa.htki.de/health

Keep this application separate from the existing Eventhacker application.
The additional hostname uses the same dedicated DocumentRoot and its own
Let’s Encrypt certificate. Its approved DNS A record points to the existing
XPA server; the hosting skill records the before/after DNS evidence separately.
No database provisioning or migrations are part of this release.

## Local validation and credential guard

Use the existing XvX Python environment; do not create another environment.
Install the committed Composer lock with network disabled and scripts/plugins
disabled. The initial lock reuses the verified local Laravel runtime package
versions. The local Composer cache must contain those distributions. No registry
metadata lookup is required. Keep vendor, .env and caches outside Git.

```sh
COMPOSER_DISABLE_NETWORK=1 composer install --no-dev --no-scripts --no-plugins --prefer-dist
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
cp .env.example .env
php artisan key:generate --force
php scripts/check-app.php
bash -n scripts/deploy-to-ai.sh scripts/install-release.sh
```

For first initialization only, create .env as above; never replace an existing
runtime environment. Native protection availability is recorded in the task.
When unavailable, the canonical rules authorize the existing internal Git Skill
guard. Set XVX_PUSH_GUARD to that existing reviewed push_guard.py and
XVX_GITLEAKS_BIN to its checksum-pinned scanner. The release checker verifies
both guard and policy checksums before loading them. It checks every reachable
configuration snapshot and the exact release's full history with the pinned
scanner and without repository exclusions. A failure blocks deployment.

Use that guard's guarded_push operation for publishing the exact checked commit.
Never substitute a raw push, suppress a finding or claim every writer is guarded.
Review upstream changes to the guard before updating its pinned checksums.

## Application deployment

From the clean, tested checkout at the exact pushed origin/main commit:

```sh
# Execute as root remotely through the existing root@ai SSH authorization.
bash scripts/deploy-to-ai.sh
```

The wrapper rechecks the exact release, runs the credential guard, installs
locked dependencies offline, and runs the application checks. It stages a
dependency-only archive over SSH, hashes it and executes committed installer
bytes. The installer locks XPA deployment, refuses an unmanaged/dirty/divergent
server tree or changed upstream release, and only fast-forwards the confirmed
application repository. Source is never edited directly on the server.

The installer creates the initial runtime key without displaying it and protects
.env as root:www-data 0440. Existing environment files require those permissions
and are preserved. Only runtime storage is group-writable. Bootstrap configuration
caches contain the key and remain outside public/, readable by root/www-data.
No credential is copied into source, the archive, reports or notifications.

The verified local dependency artifact avoids server registry/download access.
Composer validates its installed package graph against the committed lock and
regenerates application autoload files with scripts/plugins disabled. The release
marker is compiled into configuration without editing .env. Blade is compiled
as www-data. Local application checks must confirm DE/EN content, unavailable
patient routes, response headers and the exact release marker. The deployment
log in .git records previous/target revisions, dependency digest and outcome.

If a dependency/cache/check step fails, the checkout may already have advanced.
Inspect the failure and deploy a locally prepared, reviewed, guarded-pushed revert
through this same process. Do not reset unknown server changes. The installer
does not change Apache, restart other services or claim public HTTPS success.

## Dedicated TLS and live verification

Run `bash scripts/deploy-tls.sh` for the original hostname or
`bash scripts/deploy-tls.sh xpa.eventhacker.de` for the additional hostname,
after the real public directory exists and the
same application release is deployed. It uses the unchanged committed XvX
hosting_hetzner installer from source release
838a3c9d9bcd6b7949ba4e20239f6e211f47ff47, retained at
scripts/hosting/install-letsencrypt.sh. This lets XPA's exact guarded release
own its integration without deploying another task's uncommitted XvX wrapper.
The wrapper checks the clean, pushed application SHA and the same credential
guard, then supplies the fixed approved domain, DocumentRoot and existing SSH
target. The established installer provides HTTP-01, a dedicated vhost, a production
certificate, same-host redirect, renewal reload hook and configuration rollback.
Keep TLS certificate/key files on the host. Use verified HTTPS throughout.

Read back /health and match the exact application SHA.
The TLS wrapper reads the installed application revision and requires it to be
an ancestor of its guarded workflow release. TLS-only changes therefore keep
the existing application release marker while verifying that exact revision.
Check DE and EN pages, strict certificate hostname/issuer/dates, the same-host
HTTP redirect, HTTP-01 probe,
and absence of exposed environment/source files. A configured renewal timer is
not evidence that a future renewal succeeded. A staging renewal rehearsal needs
its own whitelisted endpoint; do not bypass the whitelist.

Publish and read back the public-safe Map Loadsheet through its established
release workflow. Notify ceo@htki.de through localmail only with accurate live
status. Keep full patient-record acceptance and production data approval open.
