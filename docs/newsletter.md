# xPA newsletter

The bilingual `/newsletter` form subscribes only to the dedicated central
Listmonk `xPA Open Health` list (ID 4). Its public UUID is in config/newsletter.php.
The list is public and uses double opt-in. Do not switch to single opt-in,
import existing addresses or reuse another brand's list.

Only newsletter routes use the standard Laravel web middleware, encrypted
file sessions and CSRF validation. Secure, HttpOnly, SameSite=Lax cookies are
restricted to `/newsletter`. Existing public pages remain cookie-free.
The shared file cache limits attempts per keyed IP hash and email hash.
Explicit consent and a honeypot are validated before the Listmonk request.
Addresses are never flashed into sessions or sent in URLs. Failure logs contain
only an exception class; API requests are never automatically retried.

The central service sends confirmations and supplies unsubscribe links.
No campaigns or schedules are created by this release. Existing Mailjet relay
configuration is reused without copying credentials into the application.
Consent copy version: 2026-12-01. The privacy notice identifies Picologic GmbH,
Listmonk and Mailjet and separates newsletter data from patient records.

Run `php scripts/check-newsletter.php` for synthetic HTTP and transport checks.
These do not send mail. A controlled authorized inbox check is still needed to
verify actual receipt, confirmation and unsubscribe; API acceptance alone does
not verify those outcomes.
