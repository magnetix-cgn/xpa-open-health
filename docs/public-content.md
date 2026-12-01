# Public roadmap and secondary-use article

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
