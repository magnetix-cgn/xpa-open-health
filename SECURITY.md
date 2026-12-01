# Security review and reporting

xPA is in development. The public bootstrap does not provide patient-record
storage or sign-in. RFC drafts and peer-review invitations are not security
approval and do not authorize testing against live infrastructure.

Use an isolated local environment with synthetic data for code review and
testing. Ordinary design feedback belongs in:
https://github.com/magnetix-cgn/xpa-open-health/issues/7

Do not post patient records, credentials, session material, private logs or
actionable vulnerability details in public issues, comments or pull requests.
A dedicated private vulnerability channel has not yet been verified. If you
identify a sensitive finding, ask the maintainer to establish a private channel
using a public contact request that contains no technical finding details.
Do not send the finding until the intended channel and recipient are confirmed.

There is no published response-time commitment or independent security
certification. Supported releases, incident handling and private reporting
need to be defined before a real-data pilot. See RFC-0001 for the current gaps:
https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md
