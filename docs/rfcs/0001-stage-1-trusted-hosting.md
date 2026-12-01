# RFC-0001: Stage 1 trusted hosting and independent instances

| Field | Value |
| --- | --- |
| Status | **Draft for peer review; not accepted** |
| Version | **0.2** |
| Created / updated | 1 December 2026 |
| Project | xPA Open Health |
| Review and comments | https://github.com/magnetix-cgn/xpa-open-health/issues/7 |
| Related implementation task | https://github.com/magnetix-cgn/xpa-open-health/issues/4 |
| Public source baseline | `a0beaca554dce2b9900c8ed0fd8b968461b30247` |

## 1. Abstract and review request

xPA proposes a personal health record that a person can operate independently
or entrust to a chosen host. Stage 1 is an invitation-only pilot with SSO, a
private record timeline, documents and visit entries. Its Standard mode makes
record content readable to the application and its sufficiently privileged
operator. It does not provide end-to-end encryption.

We invite independent review of the design, the public implementation and the
gap between them. Please challenge assumptions, propose tests and identify
missing protections. **This RFC is not evidence that the application is safe,
audited, compliant or ready for real medical records.** No independent security
review or approval is recorded in this version.

## 2. What can be reviewed today

The source baseline contains a bilingual public status page, exact-release
health response and deployment scripts. It does not contain a working private
record application. The following references are pinned so review findings do
not silently change when main advances:

| Area | Source at the baseline |
| --- | --- |
| Public routes and unavailable record functionality | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/routes/web.php |
| Middleware registration | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/bootstrap/app.php |
| Response headers | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/app/Http/Middleware/ResponseHeaders.php |
| Existing bootstrap checks | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/scripts/check-app.php |
| Dependencies | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/composer.lock |
| Deployment entry point | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/scripts/deploy-to-ai.sh |
| Release installer | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/scripts/install-release.sh |
| Credential release check | https://github.com/magnetix-cgn/xpa-open-health/blob/a0beaca554dce2b9900c8ed0fd8b968461b30247/scripts/check-release.py |

| Capability | Current evidence | Stage 1 requirement |
| --- | --- | --- |
| Public hosting | Bootstrap source and prior HTTPS release verification | Preserve guarded deployment |
| SSO and private sessions | Separate incomplete, untested draft; no published review commit | Publish and test a pinned implementation before approval |
| Account isolation | Not implemented | Enforce ownership on every operation |
| Record, upload and visit storage | Not implemented | Implement private storage and gateway authorization |
| Export and restoration | Not implemented | Verify complete export and restoration |
| Independent installation | No verified installation on a second instance | Document and test before claiming self-hosting support |
| Open-source licensing | Public source; no project license selected at baseline | Publish an explicit license before promising reuse rights |

The unpublished SSO draft is not part of this public review package. Its
existence is not implementation acceptance. The next code-review revision must
include a public commit/PR, a change summary and reproducible synthetic tests.
The existing bootstrap checks do not test SSO, authorization, uploads or storage.

## 3. Goals, scope and meaning of trust

Stage 1 provides each invited account with its own timeline. A person can add
a PDF, JPEG or PNG document, assign a title/date/category, and create a visit
entry with date, practitioner/practice, reason, notes and linked documents.
Viewing, downloading, editing, date/type filtering, deletion and complete export
are proposed first-release operations. Original uploads and edits retain their
provenance under an explicitly defined retention policy.

"Trusted users" means people who choose to trust their hosting operator with
server-readable content. It does not mean that members can read each other's
records. A normal support role must not acquire clinical access merely by role
assignment, while privileged host administration remains inside this trust
boundary and can technically access plaintext.

Stage 1 excludes automatic access for doctors or relatives, cross-instance
sharing, automatic medical-file import, external AI processing, federation and
client-side encryption. Each requires a separate proposal and acceptance.
There is no claim of ePA approval, TI connectivity or replacement of the ePA.

## 4. Independent hosting and transparency

The target is multiple independent installations with separate records,
credentials, access policy and backups. "Decentralized" means a choice of
operator and independent instances; it does not mean peer-to-peer replication,
blockchain, automatic federation or an inherently safer host.

The initial hosted pilot uses the existing Laravel/Apache application and
Authentik SSO. A self-hosted instance must be able to configure its own OIDC
provider without a mandatory account, storage service or authorization check
controlled by the original operator. Changing provider must not silently relink
accounts using matching email addresses. Provider migration needs explicit,
verified account mapping and an audit trail.

Transparency requires published code, dependency versions, data-flow and
installation documentation, and the deployed source revision. It does not make
patient data, keys, private logs or host administration public. Public code
alone neither proves the deployed bytes match it nor guarantees security.

Portability requires original files plus documented machine-readable metadata,
checksums and relationships, followed by a tested import into another isolated
instance. Export alone does not demonstrate a working migration. A permissive
or copyleft license remains an explicit owner decision, not an assumption.

## 5. Data flow and trust boundaries

1. The browser reaches the application over HTTPS. The application starts an
   OIDC flow; the identity provider authenticates the person.
2. The application verifies the callback, resolves an invited local account
   and establishes a server-side session. Authentication is not record access.
3. Each record request resolves ownership from that verified session. The
   browser cannot choose an authoritative account ID in a request body.
4. Relational operations go through the existing MySQL skill gateway with
   scoped permissions, parameters and audit. File bytes use private storage
   outside the public web root, with downloads mediated by authorization.
5. Uploads remain quarantined until validation and scanning succeed. Metadata
   and file state must agree; failed writes are reconciled without publishing
   orphaned or unchecked attachments.
6. Backups and exports cross separate confidentiality boundaries and require
   equivalent access controls. No record payload is sent to external AI.

The gateway can become a powerful shared component. Its caller identity,
per-user authorization contract, transaction behavior and failure semantics
are unresolved dependencies. An administrator-supplied SQL endpoint or a shared
service credential alone does not provide tenant isolation. The first release
must fail closed when authorization or gateway state cannot be verified.

## 6. Threat model

Assets include original documents, clinical text, account mappings, sessions,
backups, integrity of the timeline and the ability to restore or export it.
Attackers considered include unauthenticated callers, a malicious invited
account, a stolen session, malicious file content, a compromised dependency
or identity provider, and an external party compromising the host.

| Threat | Required control / review evidence |
| --- | --- |
| Cross-account read/write or guessed file IDs | Server-side ownership checks on every route, preview, export and storage job; two-account negative tests |
| Login CSRF, callback replay or token substitution | Bound single-use state, nonce, PKCE, strict token validation and callback rejection tests |
| Stolen or stale session | Secure session policy, rotation, expiry, logout and tested account-disable behavior |
| Malicious uploads or path traversal | Content validation, quarantine, generated storage names, bounded processing and denied direct file URLs |
| Stored XSS or unsafe preview | Escape notes/metadata, avoid active document embedding and test untrusted filenames/content |
| Database or gateway misuse | Parameterized scoped operations; caller and owner verification at the gateway boundary |
| Backup/export leak or incomplete deletion | Protected artifacts, explicit retention, tested restoration and documented deletion limits |
| Dependency or deployment compromise | Locked dependencies, guarded release objects and a verifiable deployed revision; review remaining writer paths |
| Host or identity-provider compromise | Explicit trust limitation, least privilege and response/recovery plan; Standard mode cannot promise operator-blind storage |

Availability, storage exhaustion and resource abuse require quotas, upload and
request limits, monitoring and recovery. Public and user-visible logs must not
contain clinical text, tokens, credentials or sensitive filenames.

## 7. Proposed security requirements

### 7.1 Identity and session

Use a maintained OIDC implementation with authorization code and PKCE S256;
do not build a new token-verification protocol. Configure trusted issuer and
endpoints on the server, exact callback URLs and explicit permitted algorithms.
Never obtain a trusted verification URL from an unverified token. Prefer
asymmetric signing with reviewed key discovery/rotation behavior. The exact
library, supported algorithm and provider version remain review decisions.

Verify signature, issuer, audience, applicable authorized-party claim, expiry,
not-before/issued-at constraints, nonce and subject. Use `(issuer, subject)` as
the stable account key. Email is profile information, not an automatic merge
or ownership proof. State and PKCE verifier must be session-bound, expire and
be consumed once. Do not retain tokens unless required by a documented flow.

Use secure, HttpOnly, appropriately SameSite session cookies, CSRF protection
for mutations, rotation after login, and server-side invalidation on logout.
Define idle/absolute expiry and membership-revocation delay explicitly. The
review proposal requires MFA for pilot access; actual IdP enforcement and its
evidence must be specified. Local logout and IdP logout have distinct effects.

The bootstrap currently has stateless routes and `form-action 'none'` in its
CSP. The authenticated release needs deliberately registered session/CSRF
middleware and a reviewed CSP for its actual forms. Adding a login link is not
evidence that these controls exist.

### 7.2 Documents, records and storage

Keep storage private and use generated object identifiers. Initially allow only
PDF/JPEG/PNG with verified extension, MIME and content signature; start with
a proposed 20 MiB per-file limit and separately bounded account quotas.
Scanner failure leaves an upload unavailable. Do not execute uploaded content;
serve authorized downloads with safe disposition and content-type headers.
Treat previews and metadata as untrusted. Active-content handling and whether
previews are initially offered remain open decisions.

Authorize reads, writes, deletes, linked visits, previews, exports and background
jobs independently. Define ownership before persistence. Avoid mass assignment
of owner fields. Plan atomic database writes and compensating file cleanup
through the gateway contract. Use encryption for transport and protected
backups; any at-rest encryption must state where keys live and what compromise
it protects against. Server-unlocked disks do not prevent operator access.

Record security-relevant access and changes without duplicating medical text
in ordinary logs. A local append-only log is not tamper-proof against host root.
Specify retention, deletion, backup expiry and export expiry before real use.

### 7.3 Releases and operations

Use the existing local-development, guarded commit/push and repository-owned
release workflow. Do not edit application code directly in production. Review
its privileged installer, dependency artifact handling, secret-source boundary
and recovery behavior; the bootstrap deployment is not proof of pilot readiness.
Do not silently enable database migrations in the existing installer.

Prepare explicit schema changes and restoration/rollback procedures before the
first storage release. Database schema changes need a separately checked gateway
workflow. Publish only public-safe evidence and synthetic fixtures. A clean
scanner result is a limited check, not proof that every credential or flaw is
absent. Rehearse restoring a record and its attachments in an isolated instance.

## 8. Decisions requested from reviewers

| ID | Question |
| --- | --- |
| Q1 | Does Standard mode communicate operator/IdP trust honestly, including host and backup compromise? |
| Q2 | Which maintained OIDC client, provider configuration, MFA evidence and key-rotation tests should be required? |
| Q3 | Is stable identity mapping sufficient for provider changes, account recovery and membership revocation? |
| Q4 | Can the MySQL gateway enforce caller/owner scope and atomicity without a privileged bypass? |
| Q5 | Are quarantine, scanner failure handling, size limits and the proposed preview boundary adequate? |
| Q6 | Which retention/deletion, export and recovery semantics are acceptable for a small pilot? |
| Q7 | What evidence establishes an independently runnable installation, including identity and gateway services? |
| Q8 | Which source-license and contribution terms should the owner choose before reuse is advertised? |
| Q9 | Which protections or failure cases are missing from the release gates below? |

## 9. Acceptance gates and rollout

All are open in this draft; this list does not claim successful testing.

- [ ] G1: Publish a pinned implementation commit/PR with a gap/change summary.
- [ ] G2: Reproduce local setup and test results using synthetic data, with
  explicit dependency versions and no production configuration.
- [ ] G3: Reject wrong issuer/audience/signature/nonce, expired or replayed
  callbacks, missing PKCE and uninvited accounts; verify provider key rotation.
- [ ] G4: Verify session fixation protection, expiry, logout, CSRF, MFA and
  membership-disable behavior, including the actual revocation bound.
- [ ] G5: Two synthetic users cannot read, change, link, preview, export or
  delete each other's records; storage URLs and background jobs obey the same rule.
- [ ] G6: Reject spoofed, oversized and malicious uploads; scanner outages,
  interrupted writes and gateway failures leave no accessible unchecked files.
- [ ] G7: Restore documents, metadata and relationships from a protected backup;
  verify export/import on an independent instance and the documented deletion limits.
- [ ] G8: Pass the existing release guard plus feature-specific tests; rehearse
  deployment/schema recovery and independently verify the deployed revision.
- [ ] G9: Record review findings, unresolved risks and explicit pilot acceptance;
  establish a private vulnerability channel before inviting adversarial testing.

Suggested sequence: complete SSO/account isolation, implement Standard storage
and timeline, verify recovery and independent installation, then consider a
small pilot. Real-data use requires a separate explicit operational decision.
Encryption, delegated sharing and TI integration remain separate milestones.

### 9.1 Future proposal: patient-controlled secondary use (outside Stage 1)

**Design only. Not implemented, accepted or available for real records.** This
revision does not extend Stage 1 or relax gates G1-G9. It records a separate
future capability for review under implementation/documentation task:
https://github.com/magnetix-cgn/xpa-open-health/issues/8

A person may eventually choose to prepare a separate, sanitised derivative of
a report for a defined research purpose or for public release. The original
record stays private and unchanged. Private is the default for originals,
derivatives, previews and interrupted jobs. No automatic, inferred, bundled or
preselected consent is allowed. No record-processing code or patient-data test
fixture is introduced by this documentation and public-website revision.

#### Separate destinations and decisions

Research access must identify the approved recipient/project, purpose, exact
material version, duration and permitted use. Require authenticated named
recipients, least privilege, time-bounded grants, access auditing and controls
against onward disclosure. A research grant is not public-release consent and
does not authorise a new purpose, recipient or derivative. Research material
that remains identifiable must not be relabelled anonymous or handled as public
content. The legal and operational basis remains an unresolved prerequisite.

Public release is a separate explicit decision with a stronger disclosure
boundary. Explain that downloaded or redistributed copies may be impossible to
recall. Revoking a research grant stops future authorised access within a stated,
tested bound; it cannot erase previously obtained copies or completed analyses.
Removing a public URL does not withdraw mirrors, caches or downloads. Document
recipient retention/deletion obligations and their enforcement limits before
asking for consent. Never promise universal revocation.

#### Preparation, full preview and version-specific authorisation

Proposed states are private original -> private derivative -> risk review ->
private full preview -> explicit authorisation -> release to the chosen
destination. Failure, uncertainty, timeout or scanner outage stays private.

Generate the derivative without editing or exposing the original. Inventory
all text, pages, images, attachments, embedded objects and metadata. Remove or
transform identifying material; exclude unsupported content rather than treat
an incomplete extraction as safe. Let the person inspect the exact rendered
pages, text, every image and attachment, including retained metadata, and exclude
individual items. Apply the same assessment to thumbnails and alternate formats.

Bind authorisation to a digest of the final byte-level payload and manifest,
recipient/purpose, destination and assessment revision. Any content, attachment,
metadata, recipient or purpose change invalidates prior consent and requires a
new preview and authorisation. Release only the reviewed immutable version;
reject stale jobs, concurrent edits and attempts to substitute an original.
Patient confirmation is necessary, but is not evidence that anonymisation has
succeeded. The system needs an independent, documented risk decision as well.

#### Residual identification risk: fail closed

Pseudonymisation is not anonymity. Review direct identifiers and linkage risks:
rare conditions, contextual or exact dates, location, clinician and third-party
identifiers, combinations across reports and externally available information.
Inspect DICOM headers, EXIF, PDF metadata and hidden/OCR layers, forms, comments,
attachments, burned-in annotations, facial features and other identifying image
content. Redacting visible text while retaining an underlying layer is a failure.

Define a reviewable risk-assessment method, qualified review responsibility and
acceptable residual-risk criteria before implementation; this draft selects no
automatic numeric threshold or guaranteed anonymisation technique. If residual
risk cannot be acceptably resolved, block release or remove the affected item.
Missing tools, incomplete parsing, ambiguous consent or unsupported formats
must never imply approval. No external AI processing of patient records occurs
by default; a future integration needs its own explicit data-flow decision.

#### Private audit and separate future acceptance

Keep owner, reviewer, recipient, consent, assessment, digest and revocation
history in protected audit storage. Do not copy patient identifiers, original
filenames, clinical details or private linkage keys into public URLs, release
manifests, repository history or public logs. Review the derivative's own
manifest for identification risks. Define retention and key handling explicitly.

All future gates below remain open. Use synthetic fixtures only:

- [ ] SU1: A qualified review defines anonymity/risk criteria and separately
  approves research-purpose and public-release processing; no compliance claim.
- [ ] SU2: Detect or safely reject synthetic hidden PDF layers/attachments,
  DICOM/EXIF identifiers, burned-in text, faces, rare/contextual linkage and
  third-party details; scanner/parser outages fail closed.
- [ ] SU3: Full preview and item exclusion cover exact released pages, text,
  images and attachments; stale or changed payloads invalidate authorisation.
- [ ] SU4: Default-private, per-release consent, destination separation, expiry,
  concurrency and unauthorised download tests pass for two isolated accounts.
- [ ] SU5: Verify research-recipient controls, audit privacy, revocation bounds
  and honest public-withdrawal limits without creating public identity links.
- [ ] SU6: Complete separate implementation/security/operational review and
  deployment acceptance before any real-data release. Publishing this proposal
  or narrating it does not satisfy those gates.

Reviewers: who can assess residual risk, how is its decision evidenced, which
material must be excluded, and what recipient controls are enforceable? Keep
these questions open rather than equating a successful automated scan or a
patient click with anonymity.

## 10. How to comment and review safely

Ordinary architecture comments belong in:
https://github.com/magnetix-cgn/xpa-open-health/issues/7

For separate findings use the repository's RFC feedback issue template, or send
a documentation PR. A GitHub account is required to submit comments through
these interfaces. Include:

```text
RFC: 0001, Draft v0.2
Section / question ID:
Implementation commit (or: design only):
Observation and impact:
Suggested change:
Synthetic test or acceptance evidence:
Remaining uncertainty:
```

Review by reading public code and running an isolated local instance with
synthetic fixtures. This invitation does not authorize penetration tests,
scans or exploit attempts against the live service or unrelated infrastructure.
Do not post patient data, credentials, private logs or actionable vulnerability
details in issues or PRs. Follow the repository's SECURITY.md; a verified private
reporting channel is still to be established. A safe public contact request
must not include the finding itself.

Maintainers should acknowledge feedback, record accepted/rejected/deferred
outcomes with reasons and tests, increment the RFC version for substantive
changes, and link findings to the exact implementation revision. Nobody's
name or affiliation will be presented as an endorsement without permission.

## 11. References and revision history

Existing broader plan (some milestones are superseded for stage 1):
https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/internal-area-plan.md

Authentik provider reference for configuration and signing behavior; not proof
that the proposed xPA integration is implemented:
https://docs.goauthentik.io/add-secure-apps/providers/oauth2/

Official gematik ePA resources, illustrating why this RFC does not claim that
the ePA has no open technical resources:
https://github.com/gematik/ePA-Basic

| Version | Date | Change |
| --- | --- | --- |
| 0.1 | 1 December 2026 | Initial public design-review draft; pinned bootstrap baseline, open gates and no security approval |

| 0.2 | 1 December 2026 | Added section 9.1: future secondary use, separate research/public decisions, immutable consent, complete preview, residual-risk failure boundaries and open SU1-SU6 gates; Stage 1 and G1-G9 unchanged |

Frozen prior draft v0.1, retained for version-specific review:
https://github.com/magnetix-cgn/xpa-open-health/blob/432c0473975d59f75e7fb7d00ee59b89286cb998/docs/rfcs/0001-stage-1-trusted-hosting.md
