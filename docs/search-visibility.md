# Public search visibility

Task: https://github.com/magnetix-cgn/xpa-open-health/issues/25

The operator requested Google and AI search discoverability on 2 December 2026.
Previously, public HTML used `noindex, nofollow`, robots.txt blocked general
crawlers and sitemap.xml returned HTTP 404. These were observed blockers;
the sampled search results do not prove Google index coverage or exclusion.

Only the public information paths in `config/seo.php` return indexable HTML.
Their German and English versions have canonical URLs, reciprocal language
alternates and WebSite/WebPage JSON-LD. The secondary hostname retains its
existing canonical redirect. The sitemap lists those same public language URLs.
Newsletter, health and unavailable application routes receive noindex headers.
Robots directives are discovery instructions, never access controls.

`/llms.txt` provides a short optional source guide with current development
limitations. It is not a universal AI-search protocol or an indexing guarantee.
Public pages remain readable as server-rendered HTML without JavaScript.
No patient records, authentication or medical upload functionality is released.

Run `php scripts/check-seo.php` alongside the existing application checks.
Both release scripts run it before reporting application verification. Verify
robots.txt and llms.txt over public HTTPS after deployment as Apache serves them
as static files. An alternate-host static file may be served without Laravel's
redirect middleware; its content still identifies the canonical origin.

Google Search Console ownership, sitemap submission and URL inspection require
separate verified account access. This change does not establish those actions
or promise rankings, inclusion, crawl timing or AI citations. After a successful
release, an authorized owner can submit https://xpa.htki.de/sitemap.xml in Search
Console and inspect the canonical German and English homepages. Retain the
development notice when describing xPA in search snippets or source summaries.
