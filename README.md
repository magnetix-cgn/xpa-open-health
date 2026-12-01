# xPA Open Health

## RFC draft and peer review

RFC-0001 Draft v0.2 describes the proposed first usable release, independent
hosting, trust boundaries, security requirements, implementation gaps and a
future secondary-use proposal outside Stage 1:

https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md

Architecture feedback and review discussion:

https://github.com/magnetix-cgn/xpa-open-health/issues/7

The draft is not a security approval. Authentication and patient-record
features are not implemented on the public main branch. Reviewers should use
the pinned source references and acceptance checklist in the RFC. For sensitive
findings, follow SECURITY.md rather than posting exploit details publicly.

Laravel hosting bootstrap for https://xpa.htki.de/.

The initial release displays a German/English development status page and exposes
an exact-release health response at /health. The patient-record application,
sign-in and uploads are not available yet. No patient data is included.

See docs/deployment.md for local checks, guarded publishing, dedicated Apache
hosting, TLS and the remaining application acceptance boundary. Final licensing
and production approval remain separate from this technical bootstrap.

The bilingual public roadmap, secondary-use article/audio and contribution
invitation are documented in docs/public-content.md. Local validation includes
`php scripts/check-public-content.php`; public availability depends on the
separately approved website deployment.
