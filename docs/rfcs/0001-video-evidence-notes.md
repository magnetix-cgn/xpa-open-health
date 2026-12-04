# RFC 0001: time-coded ePA video review notes

Version 0.2 · 1 December 2026 · Transcript review of all four requested recordings

## Scope and evidence quality

This is a transcript-based design review, not a security audit, medical advice,
legal assessment or finding that a past ePA vulnerability persists today. Three
recordings have original German YouTube automatic captions; the exact 39C3
recording has local Whisper-small CUDA FP32 transcription. Its resumable run
used five-minute chunks, source-relative timestamps and retained checkpoints.
Their raw VTT files,
metadata and hashes are retained privately. Derived analysis text removes rolling
caption duplicates and markup; the raw captions remain intact. Caption timestamps
are source timings, not reconstructed estimates. Recognition errors remain,
particularly in names, acronyms and technical terminology. Slides and their QR
references have not been independently reviewed; there is no speaker diarization.

Both original CCC audios were imported from the publisher-linked sources and
fully decoded without reported errors. The exact 39C3 recording was transcribed
locally; a different recording or reaction with the same title was not substituted.
The checkpointed run retained 13 chunks. Automatic recognition remains
unverified text, not factual proof. The local decoder used Whisper-small,
CUDA FP32, German, beam size 1 and no previous-text conditioning.

RFC target checked during this run: **Draft 0.2**, still unaccepted, file blob
`06857d328502332d75e07c9f17a213fd1503bf71`. Its public implementation baseline is
`a0beaca554dce2b9900c8ed0fd8b968461b30247`. The current RFC already includes
future secondary-use section 9.1 and open SU1-SU6 gates. Findings below distinguish
existing design coverage from missing implementation evidence or proposed detail.

https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md

## Source register

| ID | Recording and attribution | Date and acquisition | Coverage |
| --- | --- | --- | --- |
| S1 | Schlechte Karten - IT-Sicherheit im Jahr null der ePA für alle; official page names Bianca Kastl | Event 29 December 2025; official page says 60 minutes | Exact original audio, 3,619.16 seconds, fully decoded; local Whisper-small CUDA FP32; 723 timed segments, approximately 8,148 words |
| S2 | Stefan Streit: Digitalisierung in der Medizin 2026 – elektronische Patientenakte (ePA) für alle? SOS; official media.ccc.de upload | YouTube upload 6 June 2026; 3,640 seconds | German original automatic captions; 1,649 derived word-timed cues, approximately 9,015 words |
| S3 | Die wichtigsten Infos zur elektronischen Patientenakte: Interview mit den ePA-Hackern; heise & c't, guests Bianca Kastl and Martin Tschirsich; hosts Marie-Claire Koch and Volker Zota | Description says interview on 10 January; upload 14 January 2025; 4,240 seconds | German original automatic captions; 1,937 derived word-timed cues, approximately 11,503 words; mixed-speaker discussion |
| S4 | Wie die ePA so die Wallet - Eine freundliche Einführung in unterkomplexe IT-Infrastrukturen; official page and upload name Gregor "Little Detritus" Bransky | Event 12 September 2026; official YouTube upload 5 October 2026; 3,029 seconds | German original automatic captions; 1,319 derived word-timed cues, approximately 7,087 words |

S1 requested source:
https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle

S2 recording:
https://www.youtube.com/watch?v=KsqrB0FTqQ4

S3 recording, with a lowercase final **c**:
https://www.youtube.com/watch?v=AWw0ME1o94c

S4 requested source:
https://media.ccc.de/v/2026-779-wie-die-epa-so-die-wallet-eine-freundliche-einfuhrung-in-unterkomplexe-it-infrastrukturen

S4 official alternate recording used for caption timestamps:
https://www.youtube.com/watch?v=ZYGK2i55yeU

The alternate is published by media.ccc.de and explicitly links the exact
requested S4 event page in its description. This is stronger source association
than a matching title alone. Timestamp links below use the recording actually
transcribed. Original-page S1 time ranges are relative to the imported original audio. Current ePA status cannot be inferred by combining the 2025 interview
with the 2026 talks as though they describe one simultaneous implementation.

## Main interpretation

The most useful lessons for XPA concern the complete lifecycle of identity and
authorization, limiting the consequences of one failure, and making design
decisions and residual risks reviewable. The material does not establish that
independent hosting or public code is inherently safer. RFC 0001 already states
many of these limitations; the next useful step is to attach concrete tests and
responsibilities to them, rather than add another security promise.

The interview's call for reduced complexity and the Wallet talk's criticism of
an overly simple universal design are compatible: reduce unnecessary coupling
while retaining the separations needed for different actors, purposes and risks.
Neither is an argument to remove authorization boundaries or pilot MFA.

## Time-coded findings and RFC mapping

### F01: Treat credential issuance and recovery as part of the security boundary

**Source:** S3, approximately 05:00-10:45. The interview describes weaknesses in
issuing, retaining and transferring access credentials, alongside technical access
paths. This is a historical speaker account, not a newly reproduced vulnerability.

https://www.youtube.com/watch?v=AWw0ME1o94c&t=300s

**RFC mapping:** sections 5, 6, 7.1; Q2/Q3/Q4; G3/G4/G5.
**Existing coverage:** stable `(issuer, subject)`, no email-based automatic merge,
single-use callback state and explicit account-recovery review.
**Proposed evidence:** document invited-account bootstrap, identity-provider
administration, recovery, provider migration and disablement as one lifecycle.
Use synthetic tests for an old subject, changed email, reused invitation,
replayed callback and recovery that must not bypass membership or MFA policy.
Record who can approve each transition and the revocation bound.

### F02: Bound the damage from a single compromised component or mistake

**Source:** S3, 26:40-27:25 and 32:30-35:30. The discussion contrasts reliance on
perfect participant behavior with a system that tolerates individual failures,
and calls for localization rather than universal dependencies.

https://www.youtube.com/watch?v=AWw0ME1o94c&t=1600s

https://www.youtube.com/watch?v=AWw0ME1o94c&t=1950s

**RFC mapping:** sections 4-6 and 7.2; Q1/Q4/Q7; G5/G7.
**Existing coverage:** isolated records, scoped gateway calls and independent
installations are proposed; Standard mode explicitly trusts privileged operators.
**Proposed evidence:** add a small failure-impact matrix for ordinary account,
support role, application service, identity provider, gateway and backup access.
Verify two-account isolation in downloads, exports and jobs. State honestly which
privileged compromises bypass application isolation; independent instances do
not remove a compromised host's access to its own plaintext.

### F03: Monitoring cannot substitute for authorization

**Source:** S3, 28:00-30:40. The interview discusses heterogeneous legitimate
workloads, weak visibility into slow misuse and operational consequences of
responding to an anomaly.

https://www.youtube.com/watch?v=AWw0ME1o94c&t=1680s

**RFC mapping:** sections 6, 7.1-7.3; Q6/Q9; G4/G5/G8.
**Existing coverage:** access logging, abuse limits and recovery are required.
**Proposed evidence:** define auditable events and a bounded response procedure;
test quiet unauthorized requests as well as obvious bulk requests. A low-rate
cross-account request must be denied before any detector is involved. Keep
clinical payloads out of operational logs. Do not promise that statistical
detection proves absence of misuse.

### F04: Review the whole trust chain, including external dependencies

**Source:** S3, 32:30-39:10. The speakers describe fragmented responsibility and
ask for public processes, implementation visibility and a comprehensible account
of accepted risks, rather than theoretical specifications alone.

https://www.youtube.com/watch?v=AWw0ME1o94c&t=1950s

**RFC mapping:** sections 4-7, 9 and 10; Q1/Q2/Q4/Q7/Q9; G2/G3/G8/G9.
**Existing coverage:** the RFC separates design, implementation and verified
deployment and identifies the identity provider and SQL gateway as dependencies.
The S1 discussion at approximately 35:00-37:40 additionally illustrates how
a mitigation can depend on information obtainable through another service;
reviewing components independently can miss that composition.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=2100

**Proposed evidence:** one owner-reviewed table linking each trust boundary to
its implementation revision, responsible operator, synthetic negative test and
unresolved risk. Include issuance/recovery and background jobs, not just HTTP
routes. An external review comment is not a security acceptance signature.

### F05: Replace absolute safety claims with inspectable evidence

**Source:** S3, 18:40-25:10. The interview asks for understandable risk assessment
and explicitly rejects treating the named researchers' agreement as the approval
mechanism for the wider system.

https://www.youtube.com/watch?v=AWw0ME1o94c&t=1120s

**RFC mapping:** abstract, sections 2, 8-10; G1-G9.
**Existing coverage:** explicit draft status, open gates, pinned baseline and no
endorsement without permission are appropriate and should be retained.
**Proposed evidence:** publish passed, failed and untested states separately,
including negative-test results and exact deployed source. Do not describe the
Mastodon outreach recipients as auditors, partners or endorsers merely because
they receive or answer a review request.

### F06: Document discoverability and metadata integrity have practical impact

**Source:** S2, 15:00-18:10. Streit describes burdens from document collections
with weak search/navigation and errors in manually assigned metadata. The
associated clinical and legal consequences are his argument, not independently
validated findings in this review.

https://www.youtube.com/watch?v=KsqrB0FTqQ4&t=900s

**RFC mapping:** sections 3, 5 and 7.2; Q5/Q6; G6/G7.
**Existing coverage:** title/date/category, original-file provenance and complete
export/import are already proposed.
**Proposed evidence:** test absent, ambiguous and corrected dates, conflicting
document titles and links, and export/import of their history. Preserve original
bytes and distinguish source metadata from user annotations. A missing search
result must not be presented as evidence that a medical fact does not exist.
This does not turn the pilot into a clinical decision system.

### F07: A whole-document decision can conceal important disclosure tradeoffs

**Source:** S2, 22:20-25:30. The talk uses a document containing both sensitive
context and useful treatment information to illustrate an all-or-nothing choice.

https://www.youtube.com/watch?v=KsqrB0FTqQ4&t=1340s

**RFC mapping:** sections 3 and 7.2; future section 9.1; Q1/Q5/Q6; SU2-SU4.
**Existing coverage:** Stage 1 excludes delegated sharing. Future secondary use
already requires a separate derivative, complete preview and item exclusion.
**Proposed evidence:** retain that scope separation. Future synthetic fixtures
should combine innocuous and sensitive content, hidden layers and attachments,
then verify that exclusion changes the exact approved derivative and digest.
Do not silently remove clinically meaningful content from an original record.

### F08: Hosting location does not establish operator-blind confidentiality

**Source:** S2, approximately 28:00-32:40. The speaker raises provider and legal
access concerns. No jurisdictional or compliance conclusion is adopted here;
those claims require qualified review of current primary material.

https://www.youtube.com/watch?v=KsqrB0FTqQ4&t=1680s

**RFC mapping:** sections 3, 4 and 6; Q1/Q7.
**Existing coverage:** Standard mode explicitly allows a sufficiently privileged
operator to read records; encryption at rest is not equated with E2EE.
**Proposed evidence:** state controller, host, administrators, key holders,
backup operators and escalation path for an installation. An EU address, open
source release or selectable host must not be advertised as a legal guarantee
or proof that the operator cannot access plaintext.

### F09: Secondary-use approval is not proof of anonymity

**Source:** S2, 32:00-36:30 and its later discussion; S4, 04:00-09:00. Both
present concerns about secondary use, context and who receives value or risk.

https://www.youtube.com/watch?v=KsqrB0FTqQ4&t=1920s

https://www.youtube.com/watch?v=ZYGK2i55yeU&t=240s

**RFC mapping:** future section 9.1; SU1-SU6.
**Existing coverage:** Draft 0.2 already distinguishes research/public release,
pseudonymisation/anonymity, contextual linkage, consent and residual-risk review.
**Proposed evidence:** make the risk method and qualified reviewer explicit;
exercise rare-condition/date/third-party linkage fixtures and refusal to release
when uncertainty remains. Do not treat a patient click, automated redaction or
revocation button as proof of anonymous or universally recallable data.

### F10: Preserve provenance and distinguish checksums from authorship

**Source:** S2, 44:30-48:40. Streit discusses how document workflows can separate
documents from associated signature information and asks for usable, integrated
controls. His description of particular systems has not been independently tested.

https://www.youtube.com/watch?v=KsqrB0FTqQ4&t=2670s

**RFC mapping:** sections 3, 4 and 7.2; Q5/Q6; G7.
**Existing coverage:** original files, checksums and relationships are proposed.
**Proposed evidence:** export/import tests must preserve relevant attachments
and relationships. Label a SHA-256 integrity check accurately: it does not prove
who authored a clinical document. Future signature handling needs its own
verification rules; no new signing framework is implied by this finding.

### F11: Separate enrollment, ordinary login and release authorization

**Source:** S4, 21:10-24:10. Bransky distinguishes initial identity verification
from routine login and criticizes unnecessary distribution of identity details.

https://www.youtube.com/watch?v=ZYGK2i55yeU&t=1270s

**RFC mapping:** section 7.1 and future section 9.1; Q2/Q3; G3/G4; SU3/SU4.
**Existing coverage:** stable issuer/subject mapping and version-specific release
consent are already separate concepts.
**Proposed evidence:** document the minimum required OIDC claims and their use.
Test that profile email/name changes do not relink records. Identify which
sensitive actions require fresh user authorization without conflating a login
session, a legal-name assertion or a research-purpose approval.

### F12: Remove unnecessary coupling, preserve necessary control boundaries

**Source:** S4, 25:20-27:40 and 30:20-32:40; compare S3, 32:30-35:30. The Wallet
talk challenges an overgeneralized architecture and calls for staged delivery
and reviewable decisions. This is a design argument, not evidence that a particular
alternative implementation is secure.

https://www.youtube.com/watch?v=ZYGK2i55yeU&t=1520s

https://www.youtube.com/watch?v=ZYGK2i55yeU&t=1820s

**RFC mapping:** sections 3-7 and 9; Q2/Q7/Q9; G1-G9.
**Existing coverage:** invitation-only Stage 1, deferred sharing/TI integration
and a separate secondary-use proposal provide useful scope boundaries.
**Proposed evidence:** an action/control table for login, recovery, relinking,
document access, export and future release. Preserve mandatory pilot MFA and
server authorization. Do not implement a weaker flow merely to appear simpler.

### F13: An open review process needs decisions and feedback outcomes

**Source:** S4, 30:20-32:30; also S1, approximately 46:30-48:30 and
57:40-58:30. Bransky explicitly recommends open development,
architecture decision records and peer review, alongside incremental delivery.
Kastl separately asks for buildable source and documented architecture decisions.
A demonstration is not evidence that an independent party can reproduce the system.

https://www.youtube.com/watch?v=ZYGK2i55yeU&t=1820s

**RFC mapping:** sections 8-10; Q7/Q9; G8/G9.
**Existing coverage:** the RFC invites scoped feedback and calls for maintained
accepted/rejected/deferred outcomes.
**Proposed evidence:** connect consequential architecture decisions to the
question, alternatives, constraints, reviewer input, reason and verification.
Record disagreement and unresolved dependencies. Do not call an open repository
or an unanswered invitation a completed independent review.

## Additional findings from the exact 39C3 recording

These are attributed observations from the 29 December 2025 talk, derived from
local automatic speech recognition. They are not fresh vulnerability tests or
an assertion about current ePA behavior. Proper names and figures in ASR are
not adopted as independently verified facts. No attack instructions are reproduced.

### F14: Destructive and recovery workflows need the same identity guarantees

**Source:** S1, approximately 04:00-05:00. Kastl discusses a separate destructive
administrative process alongside credential issuance, illustrating how an
alternative workflow can undermine an otherwise protected account.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=240

**RFC mapping:** sections 5-7.2; Q2/Q3/Q6; G3-G5 and G7.
**Existing coverage:** server-resolved ownership, deletion, recovery and
membership invalidation are proposed.
**Proposed evidence:** test account/record deletion, recovery, disablement and
future consent revocation with two synthetic identities. Knowing a name, email,
record ID or other profile information must not authorize an administrative
transition. Keep the privileged host trust limitation explicit.

### F15: A prohibition or participant instruction is not an enforced control

**Source:** S1, 09:00-11:20. The talk distinguishes declaring a credential-transfer
practice impermissible from making its consequences technically tolerable.
The legal discussion itself is not adopted as legal analysis here.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=540

**RFC mapping:** sections 6 and 7; Q1/Q3/Q9; G4/G5/G8.
**Existing coverage:** credential/session policies and operator responsibilities
are proposed.
**Proposed evidence:** distinguish documented policy, configured control and
demonstrated enforcement in the acceptance evidence. Verify disablement,
credential replacement and bounded stale-session access instead of treating
instructions or terms of use as sufficient protection.

### F16: Verify effective MFA, not the presence of an MFA screen

**Source:** S1, approximately 14:00-15:00, with clarification at 53:40-54:20. A patient-portal discussion illustrates
that advertising or displaying a second factor does not establish that it
protects the backend session and record routes.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=840

**RFC mapping:** section 7.1; Q2/Q3; G3/G4/G5.
**Existing coverage:** the RFC already demands MFA evidence and authentication
negative tests.
**Proposed evidence:** test failed, absent and replayed second-factor steps,
direct calls to private routes, recovery and sessions created before policy
changes. Specify the actual IdP policy and application/session enforcement;
do not assume an optional provider claim or a visible TOTP input proves MFA.

### F17: Additional knowledge about a person is not an independent access proof

**Source:** S1, 18:20-24:40 and 29:00-34:00. The historical account distinguishes
proof of an authentic credential from accumulating identifiers or facts that
can be learned elsewhere. It also describes changes over time; do not present
every historical state as simultaneous or still current.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=1100

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=1740

**RFC mapping:** sections 5 and 7.1-7.2; Q2/Q3/Q4; G3/G5.
**Existing coverage:** verified issuer/subject identity, strict token validation
and independent resource ownership checks are proposed.
**Proposed evidence:** knowing an object ID, account email or correct profile
metadata must not substitute for authentication or ownership. Test forged or
stale proof, wrong audience, mismatched subject and correctly guessed resource
identifiers. Do not invent a new hash of personal attributes as an access factor.

### F18: Measure the complete dependency path, including failure behavior

**Source:** S1, approximately 15:10-18:20 and 26:00-28:30. The talk connects several
dependencies, availability and mitigation placement. Specific availability
percentages and rate limits are not independently validated by this review.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=910

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=1560

**RFC mapping:** sections 5-7.3; Q4/Q6/Q7/Q9; G4/G6-G8.
**Existing coverage:** gateway/scanner outages fail closed; restore and
independent-installation evidence are required.
**Proposed evidence:** test the full login/read/upload/export path during IdP,
gateway, storage and scanner failure. Verify that retries do not expose unchecked
files, duplicate writes or detach records from their metadata. Define the scope
of access limits and recovery without equating per-component health, slow service
or a bulk-access limit with correct authorization.

### F19: Preserve restrictive state through migration and changed defaults

**Source:** S1, approximately 58:00-59:30. In the closing discussion, Kastl raises
an administrative transition that may change a previously expressed preference.
This is an attributed historical example, not verification of current insurers.

https://media.ccc.de/v/39c3-schlechte-karten-it-sicherheit-im-jahr-null-der-epa-fur-alle?t=3480

**RFC mapping:** sections 4 and 7.1-7.2; Q3/Q6/Q7; G4/G7; future SU4/SU5.
**Existing coverage:** provider changes require explicit account mapping;
secondary-use decisions are private by default and version-specific.
**Proposed evidence:** test export/import and provider changes with disabled,
expired and revoked states. Migration or a new default must not reactivate an
account, restore revoked access or infer fresh release consent. State which
settings can be preserved, which require new authorization, and how the result
is audited. This does not add delegated sharing to Stage 1.


## Suggested next RFC work, without expanding Stage 1

1. Attach a lifecycle and failure-impact table to Q1-Q4, including responsibility
   for invitation, recovery, provider changes and service/gateway access.
2. Attach precise synthetic negative tests and actual evidence to G3-G7. Keep
   open gates open until demonstrated against a pinned implementation.
3. Add a minimum-claims/action-control table and provenance terminology; keep
   medical/identity/release assertions distinct.
4. For future section 9.1, specify the risk-review method and responsible reviewer
   before implementation. Existing consent and hidden-content requirements must
   not be weakened or restated as completed work.
5. Continue the public design discussion with a documented decision log and
   private vulnerability channel. Invite critique, not endorsement or live scans.

## Review limits and next decisions

- All four requested recordings now have transcript-based review. Important
  claims, names and ASR details still require independent source/audio/visual
  spot-checks before exact quotation or adoption as verified facts.
- Verify material technical/legal/current-system assertions separately if they
  are retained as facts. This report uses them only as attributed historical
  arguments and design-review prompts.
- Maintainers should decide which recommendations to accept before revising
  RFC 0001 or its acceptance gates. These notes do not accept that RFC.
- These notes are proposed design-review input, not implementation acceptance,
  an independent audit or any speaker's endorsement. No live-service testing
  is authorized by this document. Ordinary review belongs in:
  https://github.com/magnetix-cgn/xpa-open-health/issues/7
