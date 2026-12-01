@extends('layouts.public')
@php($english = $language === 'en')
@section('content')
    <img class="care-illustration" src="/assets/xpa-care-{{ $language }}.svg" width="360" height="190" alt="{{ $english ? 'Silhouette with a heart, patient, doctor and pharmacy' : 'Silhouette mit Herz, Patient, Arzt und Apotheke' }}">
    <span class="badge">{{ $english ? 'In development' : 'In Entwicklung' }}</span>
    <h1>{{ $english ? 'Your data is yours.' : 'Deine Daten gehören dir.' }}</h1>
    <p class="lead">{{ $english ? 'Local, on your own server, or hosted by us - you choose.' : 'Lokal, auf deinem eigenen Server oder bei uns – du entscheidest.' }}</p>
    <p class="choice-note">{{ $english ? 'Open “Listen to this section” below each topic for German and English audio and transcripts.' : 'Öffne unter jedem Thema „Diesen Abschnitt anhören“ für Audio und Transkripte auf Deutsch und Englisch.' }}</p>
    <section class="project-introduction" id="about-xpa" aria-labelledby="intro-heading">
        <h2 id="intro-heading">{{ $english ? 'Meet xPA: the patient-record concept' : 'Lerne xPA kennen: die Idee der Patientenakte' }}</h2>
        <p>{{ $english ? 'A complete introduction: how xPA could organise your documents, which choices it should offer and what is still in development. Read the article or listen to the full German or English version.' : 'Eine zusammenhängende Vorstellung: Wie xPA deine Unterlagen ordnen könnte, welche Entscheidungen du treffen können sollst und was noch entwickelt werden muss. Lies den Artikel oder höre die vollständige deutsche oder englische Fassung.' }}</p>
        <p><a href="{{ request()->getSchemeAndHttpHost() }}/about-xpa?lang={{ $language }}">{{ request()->getSchemeAndHttpHost() }}/about-xpa?lang={{ $language }}</a></p>
        @include('partials.article-audio', ['audio' => config('xpa_introduction_audio'), 'audioPrefix' => 'intro-audio', 'audioHeadingId' => 'intro-listen-heading'])
    </section>
    <section class="notice" id="status" aria-labelledby="status-heading">
        <div data-narration="status">
        <h2 id="status-heading">{{ $english ? 'The patient record is not yet available.' : 'Die Patientenakte ist noch nicht verfügbar.' }}</h2>
        <p>{{ $english ? 'This website is being set up. Sign-in, document uploads and access to medical records are not yet enabled.' : 'Diese Website wird eingerichtet. Anmeldung, Dokumenten-Uploads und der Zugriff auf medizinische Unterlagen sind noch nicht freigeschaltet.' }}</p>
        </div>
        @include('partials.section-audio', ['audioSection' => 'status'])
    </section>
    <section class="notice" id="epa-objection" aria-labelledby="epa-objection-heading">
        <h2 id="epa-objection-heading">{{ $english ? 'Prepare an ePA objection' : 'Einen ePA-Widerspruch vorbereiten' }}</h2>
        <p>{{ $english ? 'The external website widerspruch-epa.de provides objection generators in German:' : 'Die externe Website widerspruch-epa.de bietet Widerspruchs-Generatoren auf Deutsch an:' }}</p>
        <p><a href="https://widerspruch-epa.de/widerspruchs-generator/">https://widerspruch-epa.de/widerspruchs-generator/</a></p>
    </section>
    <nav class="section-nav" aria-label="{{ $english ? 'On this page' : 'Auf dieser Seite' }}">
        <a href="{{ request()->getSchemeAndHttpHost() }}/?lang={{ $language }}#roadmap">{{ request()->getSchemeAndHttpHost() }}/?lang={{ $language }}#roadmap</a>
        <a href="{{ request()->getSchemeAndHttpHost() }}/?lang={{ $language }}#open-project">{{ request()->getSchemeAndHttpHost() }}/?lang={{ $language }}#open-project</a>
        <a href="{{ request()->getSchemeAndHttpHost() }}/?lang={{ $language }}#rfc">{{ request()->getSchemeAndHttpHost() }}/?lang={{ $language }}#rfc</a>
    </nav>
    <section class="roadmap" id="roadmap" aria-labelledby="today-heading">
        <div data-narration="roadmap">
        <h2 id="today-heading">{{ $english ? 'What can xPA do today?' : 'Was kann xPA heute?' }}</h2>
        <p class="status-label">{{ $english ? 'Available · Public hosting and documentation' : 'Verfügbar · Öffentliche Website und Dokumentation' }}</p>
        <p>{{ $english ? 'The bilingual project website, public source repository, RFC draft and review discussion are available. The website reports its deployed revision. The private patient record, sign-in and document uploads are not available.' : 'Die zweisprachige Projektwebsite, das öffentliche Repository, der RFC-Entwurf und die Review-Diskussion sind verfügbar. Die Website meldet ihre bereitgestellte Revision. Die private Patientenakte, Anmeldung und Dokumenten-Uploads sind nicht verfügbar.' }}</p>
        <h2>{{ $english ? 'What should xPA be able to do?' : 'Was soll xPA können?' }}</h2>
        <ul>
            <li><span class="status-label">{{ $english ? 'In development · Stage 1 proposal' : 'In Entwicklung · Vorschlag für die erste Ausbaustufe' }}</span>{{ $english ? 'Sign-in, your own private record, a timeline, documents and visit entries on a trusted instance. Account isolation, private storage and tested recovery are acceptance requirements.' : 'Anmeldung, eine eigene private Akte, Zeitachse, Dokumente und Besuchseinträge auf einer vertrauenswürdigen Instanz. Kontentrennung, private Speicherung und geprüfte Wiederherstellung sind Abnahmeanforderungen.' }}</li>
            <li><span class="status-label">{{ $english ? 'Planned · Hosting choice and portability' : 'Geplant · Freie Hosting-Wahl und Portabilität' }}</span>{{ $english ? 'Independent installation with a configurable identity provider and a tested export/import path. A working installation on a second instance is still to be demonstrated.' : 'Unabhängige Installation mit wählbarem Identitätsanbieter und geprüftem Export und Import. Eine funktionierende Installation auf einer zweiten Instanz muss noch nachgewiesen werden.' }}</li>
            <li><span class="status-label">{{ $english ? 'Planned · Later milestones' : 'Geplant · Spätere Ausbaustufen' }}</span>{{ $english ? 'Client-side encryption and scoped sharing need separate design and review. Voluntary secondary use for research or public release is outside Stage 1; it has no working release feature today.' : 'Clientseitige Verschlüsselung und gezielte Freigaben benötigen eigene Entwürfe und Reviews. Freiwillige Sekundärnutzung für Forschung oder Öffentlichkeit liegt außerhalb der ersten Ausbaustufe; eine Freigabefunktion ist heute nicht vorhanden.' }}</li>
        </ul>
        <p><strong>{{ $english ? 'Independent review: open.' : 'Unabhängiges Review: offen.' }}</strong> {{ $english ? 'A public RFC is not security approval, regulatory approval or pilot readiness. No release date is promised for these capabilities.' : 'Ein öffentliches RFC ist keine Sicherheitsabnahme, regulatorische Freigabe oder Pilotfreigabe. Für diese Funktionen ist kein Veröffentlichungstermin zugesagt.' }}</p>
        <p>{{ $english ? 'Read or listen to the secondary-use proposal in German and English:' : 'Den Vorschlag zur Sekundärnutzung auf Deutsch und Englisch lesen oder anhören:' }}<br><a href="{{ request()->getSchemeAndHttpHost() }}/secondary-use?lang={{ $language }}">{{ request()->getSchemeAndHttpHost() }}/secondary-use?lang={{ $language }}</a></p>
        </div>
        @include('partials.section-audio', ['audioSection' => 'roadmap'])
    </section>
    <section class="open-project" id="open-project" aria-labelledby="open-heading">
        <div data-narration="open-project">
        <h2 id="open-heading">{{ $english ? 'xPA is an open project' : 'xPA ist ein offenes Projekt' }}</h2>
        <p class="lead">{{ $english ? 'xPA is an open project. Your contributions are welcome: ideas, feedback, expertise, code, testing and security reviews.' : 'xPA ist ein offenes Projekt. Eure Mitwirkung ist gefragt – mit Ideen, Feedback, fachlicher Expertise, Code, Tests und Sicherheitsreviews.' }}</p>
        <p>{{ $english ? 'Start with the RFC or an issue. Use synthetic data for local tests. A project license has not yet been selected; public source does not establish an open-source license grant. This invitation does not authorise security testing against the live service. Follow SECURITY.md for sensitive findings.' : 'Startet beim RFC oder mit einem Issue. Verwendet für lokale Tests synthetische Daten. Eine Projektlizenz ist noch nicht ausgewählt; öffentlich sichtbarer Code begründet keine Open-Source-Lizenz. Diese Einladung erlaubt keine Sicherheitstests am Live-Dienst. Für sensible Funde gilt SECURITY.md.' }}</p>
        @include('partials.project-links')
        </div>
        @include('partials.section-audio', ['audioSection' => 'open-project'])
    </section>
    <section class="profile-choice" id="profiles" aria-labelledby="choice-heading">
        <div data-narration="profiles">
        <h2 id="choice-heading">{{ $english ? 'Your Choice' : 'Deine Wahl' }}</h2>
        <div class="choice-grid">
            <article class="choice-card">
                <h3>Easy Access</h3>
                <p>{{ $english ? 'The standard record: your medical information is intended to be stored on our server with access controls. You use your account to manage who may access it. This option does not provide client-side encryption.' : 'Die Standardakte: Deine medizinischen Informationen sollen zugriffsgeschützt auf unserem Server gespeichert werden. Über dein Konto verwaltest du, wer darauf zugreifen darf. Diese Option bietet keine clientseitige Verschlüsselung.' }}</p>
            </article>
            <article class="choice-card secure">
                <h3>Most Secure</h3>
                <p>{{ $english ? 'The encrypted record: content is intended to be encrypted before upload and unlocked on your own device with your personal key. Our server would store encrypted content. Local search is part of this design.' : 'Die verschlüsselte Akte: Inhalte sollen vor dem Hochladen verschlüsselt und mit deinem persönlichen Schlüssel auf deinem Gerät geöffnet werden. Unser Server würde verschlüsselte Inhalte speichern. Die lokale Suche gehört zu diesem Konzept.' }}</p>
            </article>
        </div>
        <p class="choice-note">{{ $english ? 'Two options in development. “Most Secure” names the intended protection model; its cryptographic design and implementation have not yet passed security acceptance.' : 'Zwei Optionen in Entwicklung. „Most Secure“ bezeichnet das angestrebte Schutzmodell; Kryptografie und Umsetzung haben noch keine Sicherheitsabnahme durchlaufen.' }}</p>
        </div>
        @include('partials.section-audio', ['audioSection' => 'profiles'])
    </section>
    <section class="privacy" id="privacy" aria-labelledby="privacy-heading">
        <div data-narration="privacy">
        <h2 id="privacy-heading">{{ $english ? 'Your information is private' : 'Deine Daten sind privat' }}</h2>
        <p>{{ $english ? 'Accounts are intended to use your name and email address without displaying them publicly. In an encrypted profile, readable medical content and your personal key are intended to stay on your device; our server would store encrypted content. Standard profiles are intended to use access-controlled server storage.' : 'Für dein Konto sollen dein Name und deine E-Mail-Adresse verwendet werden, ohne sie öffentlich anzuzeigen. Beim verschlüsselten Profil sollen lesbare medizinische Inhalte und dein persönlicher Schlüssel auf deinem Gerät bleiben; unser Server würde verschlüsselte Inhalte speichern. Standardprofile sollen zugriffsgeschützten Serverspeicher verwenden.' }}</p>
        </div>
        @include('partials.section-audio', ['audioSection' => 'privacy'])
    </section>
    <section class="architecture" id="architecture" aria-labelledby="architecture-heading">
        <div data-narration="architecture">
        <h2 id="architecture-heading">{{ $english ? 'How xPA is designed' : 'So ist xPA aufgebaut' }}</h2>
        <p>{{ $english ? 'Our technology plan separates sign-in and permissions from record storage. Encrypted records are intended to be unlocked and searched on your own device.' : 'Unser Technikplan trennt Anmeldung und Berechtigungen von der Speicherung. Verschlüsselte Akten sollen auf deinem eigenen Gerät entsperrt und durchsucht werden.' }}</p>
        <figure class="stack-figure">
            <div class="stack-scroll" tabindex="0" role="region" aria-label="{{ $english ? 'Technology diagram, scroll horizontally on small screens' : 'Technikdiagramm, auf kleinen Bildschirmen horizontal scrollbar' }}">
                <img src="/assets/xpa-tech-stack-{{ $language }}.svg" alt="{{ $english ? 'Planned xPA architecture: browser search and encryption, Laravel, XvX identity, MySQL skill, two profile modes and backups' : 'Geplanter xPA-Aufbau: Suche und Verschlüsselung im Browser, Laravel, XvX-Identität, MySQL-Skill, zwei Profiltypen und Backups' }}" loading="lazy">
            </div>
            <figcaption>{{ $english ? 'Planning view. The internal area, encrypted profiles and local search are not available yet.' : 'Planungsansicht. Der interne Bereich, verschlüsselte Profile und die lokale Suche sind noch nicht verfügbar.' }}</figcaption>
        </figure>
        </div>
        @include('partials.section-audio', ['audioSection' => 'architecture'])
    </section>
    <section class="architecture" id="rfc" aria-labelledby="rfc-heading">
        <div data-narration="rfc">
            <h2 id="rfc-heading">{{ $english ? 'RFC-0001 · Short overview' : 'RFC-0001 · Kurzüberblick' }}</h2>
            <p>{{ $english ? 'This is a short overview of Draft version 0.2, not a reading of the full RFC. Stage 1 proposes an invitation-only private record with sign-in, documents and visit entries on a trusted instance. Independent hosting, identity-provider choice and portability still need implementation and tests. The hosting operator can read content in Standard mode; this is not end-to-end encryption.' : 'Dies ist ein Kurzüberblick zu Entwurfsversion 0.2, keine Lesung des vollständigen RFC. Die erste Ausbaustufe schlägt eine private Akte mit Anmeldung, Dokumenten und Besuchseinträgen auf einer vertrauenswürdigen Instanz für eingeladene Personen vor. Unabhängiges Hosting, freie Wahl des Identitätsanbieters und Portabilität benötigen noch Umsetzung und Tests. Im Standardmodus kann der Hosting-Betreiber Inhalte lesen; das ist keine Ende-zu-Ende-Verschlüsselung.' }}</p>
            <p>{{ $english ? 'The secondary-use proposal is outside Stage 1. It separates controlled research access from public release and requires a private derivative, complete preview, explicit version-specific consent and a defensible anonymity assessment. Unresolved identification risk must block release. The nine Stage 1 gates and six separate secondary-use gates remain open. The RFC is a review draft, not proof of implementation, security acceptance or legal compliance.' : 'Der Vorschlag zur Sekundärnutzung liegt außerhalb der ersten Ausbaustufe. Er trennt kontrollierten Forschungszugriff von öffentlicher Freigabe und verlangt eine private Kopie, vollständige Vorschau, ausdrückliche versionsbezogene Zustimmung und eine belastbare Anonymitätsprüfung. Ungeklärte Identifizierungsrisiken müssen die Freigabe sperren. Die neun Abnahmepunkte der ersten Ausbaustufe und sechs gesonderten Punkte zur Sekundärnutzung bleiben offen. Das RFC ist ein Review-Entwurf, kein Nachweis für Umsetzung, Sicherheitsabnahme oder Rechtskonformität.' }}</p>
        </div>
        <p>RFC-0001 · Draft v0.2:<br><a href="https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md">https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md</a></p>
        @include('partials.section-audio', ['audioSection' => 'rfc'])
    </section>
    <section class="notice" id="further-information" aria-labelledby="further-information-heading">
        <h2 id="further-information-heading">{{ $english ? 'More information and interesting resources' : 'Weitere Infos und interessante Sachen' }}</h2>
        <p class="status-label"><svg width="36" height="25" viewBox="0 0 36 25" aria-hidden="true" focusable="false"><rect width="36" height="25" rx="6" fill="#ff0033"/><path d="M14 6.5 26 12.5 14 18.5Z" fill="#fff"/></svg> YouTube · Stefan Streit</p>
        <h3 lang="de">Digitalisierung in der Medizin 2026 – elektronische Patientenakte (ePA) für alle? SOS</h3>
        <p>{{ $english ? 'Stefan Streit’s German-language GPN24 talk on the electronic patient record: background, questions and discussion of digitisation in medicine.' : 'Stefan Streits Vortrag auf der GPN24 zur elektronischen Patientenakte: Hintergründe, Fragen und Diskussionsstoff zur Digitalisierung in der Medizin.' }}</p>
        <p><a href="https://www.youtube.com/watch?v=KsqrB0FTqQ4">https://www.youtube.com/watch?v=KsqrB0FTqQ4</a></p>
    </section>
    <section class="privacy" id="newsletter" aria-labelledby="newsletter-heading">
        <h2 id="newsletter-heading">{{ $english ? 'Stay up to date with xPA' : 'Bleib mit xPA auf dem Laufenden' }}</h2>
        <p>{{ $english ? 'Get project updates and new articles by email. Free, with email confirmation and an unsubscribe link in every newsletter.' : 'Erhalte Projektneuigkeiten und neue Artikel per E-Mail. Kostenlos, mit E-Mail-Bestätigung und Abmeldelink in jedem Newsletter.' }}</p>
        <p><a href="https://xpa.htki.de/newsletter?lang={{ $language }}">https://xpa.htki.de/newsletter?lang={{ $language }}</a></p>
    </section>
@endsection
