# XPA internal area and data protection plan

Version 1.0 - 30 November 2026. Planning, not implementation acceptance.
Primary host: https://xpa.htki.de/ . The Eventhacker hostname is an alias.

Stage 1 now has a review draft, RFC-0001 v0.1 (1 December 2026):
https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md
Its proposed SSO-first, owner-only pilot replaces the email-link-first sequence
below for stage 1. Other capabilities here remain longer-term proposals.
Neither document is implementation or security acceptance.

## Existing implementation

The Laravel application currently serves a bilingual public development page
and exact-release health endpoint. No patient records, doctor administration,
login, uploads or record search are available. The existing Core Auth service
provides barrier-protected registration, password login, tracked JWTs, profile
lookup and logout. Its documented version does not provide magic links or MFA;
these capabilities must be implemented and tested rather than assumed.

## First internal milestone

Put email entry and a small server-verified captcha on the landing page.
Request a short-lived, single-use email link with a uniform response that does
not reveal whether an account exists. Bind each challenge to a session and
rate-limit attempts and dispatches. Verify email ownership before account
activation. A login link is an authentication proof, never an encryption key.
Use the existing Core identity and permission model through a scoped server-side
adapter; keep the service barrier and user tokens out of frontend configuration.

After sign-in show only the current user's profile and authorized record list.
Roles are patient, verified doctor and operator; operator access must not imply
clinical access. The planned doctor email allowlist, MFA, request/approval flow
and per-document grants are required before medical-record access is enabled.
New-account welcome notifications follow the existing mail workflow once per
account. Alias provisioning and actual delivery must be verified separately.

## Two profile modes

### Standard

Store profile and record data through the MySQL skill's approved application
profile. Application-level content is available to the authorized backend.
HTTPS, per-record authorization, private storage, audit and protected backups
still apply. Standard does not mean publicly accessible.

### Encrypted

The target is that routine server administration and database/backup access do
not expose clinical content. Encrypt before upload and decrypt on the authorized
user's device. The server stores ciphertext and the minimum routing/access
metadata. An extra storage server or Docker isolation is optional separation;
a server-unlocked encrypted volume does not meet the operator-blind objective
while it is mounted and plaintext is available to server processes.

Use a reviewed cryptographic library with authenticated encryption, random
record keys and explicit key wrapping/recovery design. A patient ID, email
login token or short numeric code is not an encryption key. Never keep an
operator master decryption key if operator-blind content is the chosen goal.
Define recovery before launch; key loss cannot be solved by an ordinary server
password reset. Metadata, access patterns and account email are a separate
privacy boundary and must not be described as completely hidden.

A web client delivered by the operator can itself be replaced. Browser-side
encryption alone does not protect against a maliciously modified delivered
client. Define trusted client distribution/integrity and independent review
before claiming protection from an actively malicious operator.

## Browser search

Start with a small JavaScript search over authorized, locally decrypted record
fields, tags, dates and available document text. Keep queries and the plaintext
index on the user's device. Build the index after unlock; optionally retain
only an encrypted local index. Clear unlocked material on lock/logout and do
not put plaintext in browser logs or analytics. Large collections require
incremental loading, bounded memory and a worker; benchmark with synthetic data.
MySQL full-text search can serve Standard content, but must not receive plaintext
queries or an unprotected index for the Encrypted mode.

## XvX and skill integration

All relational reads/writes use the existing MySQL skill with parameters,
permission profiles and audit. No direct Laravel database bypass is planned.
Proposed logical records: account mapping, profile mode, documents/versions,
access requests, document grants, processing jobs and append-only audit events.
The exact schema/migration and transaction contract still need gateway review;
no live schema mutation is authorized by this planning document.

Reuse Core identity and the existing localmail path. Connect OCR and DICOM only
for the applicable requested workflow. Audio/transcription and prescription
skills are separate optional capabilities. Encrypted content is processed on
the client, or a user explicitly releases selected plaintext for a named
server-side job. Such release changes the confidentiality boundary for that job;
do not claim that server OCR or AI processing remains operator-blind.
No unattended external AI upload of patient data is part of the plan.

## Access and retention

Check ownership/grants on every read, download, preview and processing request.
Doctor verification does not grant access to all patients. Patient approval
binds a grant to specified documents and scope. Revocation prevents future
service access; it cannot erase a copy already downloaded by an authorized user.
Keep original uploads, document versions, provenance and processing results
separate. Audit references/actions without copying clinical text or login links
into ordinary logs. Specify retention and deletion before production use.

## Acceptance sequence

1. Synthetic email-login tests: captcha replay/expiry, throttling, uniform
   responses, link expiry/single-use, session rotation and logout.
2. Two synthetic patients and two doctors: isolation, allowlist rejection,
   MFA enforcement, scoped approval and immediate future-access revocation.
3. Standard storage via the gateway; Encrypted storage/network inspection
   shows no plaintext keys, documents, queries or indexes on the server.
4. Local search, key recovery/loss, attachments and mode migration tests.
5. Encrypted backup restoration, deployment/rollback, explicit production
   approval and a separately completed privacy/legal/licensing review.

No legal compliance, trademark clearance, production medical readiness or
operator-blind cryptographic acceptance is established by the current page.
