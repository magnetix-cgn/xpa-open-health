# Public roadmap and secondary-use article

## Guest commentary (task 22)

`/blog/epa-nein-danke?lang=de|en` uses `config/guest_commentary.php` for
the bilingual guest commentary by Dr. Dominik Marin. The blog index links to
both localized editions. Preserve the approved seven-paragraph text, author
attribution, satire/opinion designation, version and modification date. Keep
the editorial development-status clarification separate from the author's text.
Language switching must retain the article route. This text-only commentary
has no narration manifest and does not change existing audio sources.

The operator approved deployment for task 22. Confirm the author's publication
and translation approval before publishing this commentary. Apply all existing
application, public-content, newsletter, credential-guard and exact-release
deployment checks. Verify both article URLs, the blog index and the exact
`/health` release after deployment.

Source task: https://github.com/magnetix-cgn/xpa-open-health/issues/8

RFC-0001 Draft v0.2 records secondary use as a future proposal outside Stage 1.
The public website must continue to distinguish the hosting bootstrap from
unavailable patient-record capabilities. No clinical processing is implemented.

The German and English article source is `config/secondary_use.php`. Its title,
introduction and section headings/paragraphs form each full text transcript.
The intentional public MP3 and UTF-8 transcript release assets live under
`public/media/secondary-use/`; `config/secondary_use_audio.php` pins their paths,
SHA-256 values, source hashes and narration metadata. Both tracks use the same
Cedar voice and are disclosed as AI-generated. Native controls provide manual
play/pause without autoplay. Selecting a track pauses the other track; without
JavaScript both native controls remain usable. Changing page language preserves
the article route. Both languages remain separately available as audio/text.

Before accepting a content edit, regenerate affected narration/transcripts with
the existing XvX TTS and article-audio/Whisper workflow. Use only public article
text, validate complete audio and source agreement, deliver the verified MP3s
through the configured private Nextcloud AgentUp, and import exact readback
bytes. Never commit private endpoints, synthesis caches or raw QA output.
A changed voice, text or synthesis recipe invalidates the relevant cache.

Run the existing application checks plus this bounded acceptance check:

```sh
php scripts/check-app.php
php scripts/check-public-content.php
node --check public/assets/xpa-audio.js
```

The content check verifies both rendered languages, roadmap/contribution links,
manual audio controls, no cookies and exact transcript/media/source agreement.
It does not replace a real browser playback/layout check, independent privacy
review, anonymity validation or clinical security acceptance.

The shared public layout and stylesheet preserve the existing landing-page
appearance and its development status. The article adds no session, data store,
medical upload, consent workflow or publication API. All proposed secondary-use
acceptance gates remain open. No project license is selected by this invitation.

Before production release, run both check scripts and responsive browser tests,
then apply the existing exact-commit credential guard. Use the existing guarded
release only after deployment clearance. Verify the exact deployed revision,
DE/EN pages, MP3 checksums/MIME/range responses, actual playback and transcript
content over HTTPS. Local preview and private media staging do not mean live
publication. Preserve RFC v0.1 and peer-review history.

## Audio for individual landing-page sections

Seven sections have separate German and English narration: development status,
roadmap, Open Project, profile choices, privacy, architecture and a labelled short
RFC overview. The overview is not a reading of the complete RFC. Each section
has a native keyboard-accessible disclosure with both manual audio controls and
exact text transcripts. Only one track plays at a time across the whole page.

The visible `data-narration` containers define each spoken source. Player UI,
URLs and image internals are excluded. Headings, paragraphs, list items and
figure captions are retained in order. `config/section_audio.php` pins the same
source/media/transcript contract as the article tracks; its intentional public
release files live in `public/media/section-audio/`. The public-content check
extracts each current rendered language and rejects stale text or media hashes,
missing languages or players, and autoplay. Regenerate only affected tracks when
public copy changes, using the existing TTS, Whisper and AgentUp checks above.

## Complete introduction to the patient-record concept

`/about-xpa?lang=de|en` presents one coherent introduction to the whole proposed
patient record. It describes everyday organisation, operator choice, Standard
mode and planned client-side encryption, future sharing and secondary use, and
the verified current development boundary. Its German and English texts are in
`config/xpa_introduction.php`, version 1.0, dated 1 December 2026.

Each language has a complete reading and exact transcript. The full readings
are also prominent at the start of the homepage, before the individual topics.
`config/xpa_introduction_audio.php` pins their source/media hashes and public
release paths. The shared article-audio partial supplies native manual controls,
AI disclosure, duration, MP3 download and transcript links. The original article
and individual section recordings remain available. Release checks cover both
articles, the homepage introduction and all existing section sources.
