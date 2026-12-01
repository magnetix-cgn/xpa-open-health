@php($english = $language === 'en')
<!doctype html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>xPA Open Health</title>
    <meta name="description" content="{{ $english ? 'Your data is yours. Local, on your own server, or hosted by us - you choose. xPA Open Health is in development.' : 'Deine Daten gehören dir. Lokal, auf deinem eigenen Server oder bei uns – du entscheidest. xPA Open Health ist in Entwicklung.' }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="xPA Open Health">
    <meta property="og:url" content="https://xpa.htki.de/">
    <meta property="og:title" content="xPA Open Health · {{ $english ? 'Your data is yours.' : 'Deine Daten gehören dir.' }}">
    <meta property="og:description" content="{{ $english ? 'Local, on your own server, or hosted by us - you choose. xPA Open Health is in development.' : 'Lokal, auf deinem eigenen Server oder bei uns – du entscheidest. xPA Open Health ist in Entwicklung.' }}">
    <meta property="og:image" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">
    <meta property="og:image:secure_url" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="xPA Open Health with a heart, doctor and pharmacy illustration">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">

    <link rel="canonical" href="https://xpa.htki.de/{{ $english ? '?lang=en' : '' }}">
    <style>
        :root { color-scheme: dark; font-family: system-ui, sans-serif; background: #0a1319; color: #eef5f6; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        header, main, footer { width: min(960px, calc(100% - 40px)); margin: auto; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 28px 0; border-bottom: 1px solid #2c404a; }
        .brand { font-weight: 750; letter-spacing: .12em; }
        nav { display: flex; gap: 16px; }
        a { color: #8edbd2; overflow-wrap: anywhere; }
        a:focus-visible { outline: 3px solid #8edbd2; outline-offset: 5px; }
        main { padding: 72px 0 88px; }
        .care-illustration { display: block; width: 180px; max-width: 48vw; height: auto; margin: 0 0 28px; }
        .badge { display: inline-block; border: 1px solid #695c36; border-radius: 24px; padding: 6px 14px; color: #f5db98; font-size: .9rem; }
        h1 { font-size: clamp(2.5rem, 8vw, 5rem); line-height: 1.08; letter-spacing: -.04em; margin: 28px 0 20px; }
        .lead { font-size: clamp(1.15rem, 3vw, 1.5rem); max-width: 38rem; color: #b9cbd3; line-height: 1.6; }
        .notice { margin-top: 40px; max-width: 44rem; padding: 24px; border-left: 3px solid #8edbd2; background: #14242d; line-height: 1.7; }
        .notice h2 { margin-top: 0; font-size: 1.1rem; }
        .notice p { margin-bottom: 0; }
        .architecture { margin-top: 52px; padding-top: 28px; border-top: 1px solid #2c404a; }
        .architecture h2 { font-size: 1.45rem; }
        .architecture p { color: #b9cbd3; line-height: 1.7; }
        .privacy { margin-top: 32px; padding: 24px; border: 1px solid #36554f; border-radius: 16px; background: #102820; line-height: 1.7; }
        .privacy h2 { margin-top: 0; font-size: 1.2rem; }
        .privacy p { margin-bottom: 0; }
        .stack-figure { margin: 24px 0 0; padding: 12px; border: 1px solid #2c404a; border-radius: 18px; background: #0d2029; }
        .stack-scroll { overflow-x: auto; }
        .stack-scroll img { display: block; width: 100%; min-width: 640px; height: auto; }
        figcaption { margin-top: 16px; padding: 0 8px 8px; color: #b9cbd3; font-size: .95rem; line-height: 1.6; }
        footer { padding: 24px 0; border-top: 1px solid #2c404a; color: #95aab5; font-size: .9rem; line-height: 1.8; }
        @media (max-width: 480px) { main { padding: 48px 0 64px; } header { align-items: flex-start; } }

        :root { background: #111b29; color: #f0f5ff; }
        .brand { letter-spacing: .08em; }
        main { padding-top: 46px; }
        .care-illustration { float: right; width: 360px; max-width: 42%; margin: 20px 0 24px 32px; }
        h1 { font-size: clamp(2.5rem, 6vw, 4.6rem); max-width: 650px; }
        .lead { max-width: 640px; }
        .notice { clear: both; max-width: none; border: 1px solid #334b60; border-radius: 16px; background: #19293a; }
        .privacy { background: #15352e; border-color: #3f7664; }
        .badge { border-color: #677584; color: #d1dfec; background: #233447; }
        .architecture { clear: both; }
        .profile-choice { clear: both; margin-top: 40px; }
        .choice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .choice-card { padding: 28px; border: 1px solid #3a5667; border-radius: 18px; background: #172b3a; line-height: 1.7; }
        .choice-card.secure { background: #15352e; border-color: #4b8c76; }
        .choice-card h3 { margin: 0 0 8px; font-size: 1.55rem; }
        .choice-card p { margin: 0; color: #c5d8df; }
        .choice-note { color: #a8c1c8; font-size: .95rem; line-height: 1.6; }
        @media(max-width:650px) { .care-illustration { float: none; max-width: 100%; width: 290px; margin: 0 0 24px; } .choice-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <div class="brand">xPA / OPEN HEALTH</div>
    <nav aria-label="{{ $english ? 'Language' : 'Sprache' }}">
        <a href="/?lang=de" lang="de" @if(!$english) aria-current="page" @endif>DE</a>
        <a href="/?lang=en" lang="en" @if($english) aria-current="page" @endif>EN</a>
    </nav>
</header>
<main>
    <img class="care-illustration" src="/assets/xpa-care-{{ $language }}.svg" width="360" height="190" alt="{{ $english ? 'Silhouette with a heart, patient, doctor and pharmacy' : 'Silhouette mit Herz, Patient, Arzt und Apotheke' }}">
    <span class="badge">{{ $english ? 'In development' : 'In Entwicklung' }}</span>
    <h1>{{ $english ? 'Your data is yours.' : 'Deine Daten gehören dir.' }}</h1>
    <p class="lead">{{ $english ? 'Local, on your own server, or hosted by us - you choose.' : 'Lokal, auf deinem eigenen Server oder bei uns – du entscheidest.' }}</p>
    <section class="notice" aria-labelledby="status-heading">
        <h2 id="status-heading">{{ $english ? 'The patient record is not yet available.' : 'Die Patientenakte ist noch nicht verfügbar.' }}</h2>
        <p>{{ $english ? 'This website is being set up. Sign-in, document uploads and access to medical records are not yet enabled.' : 'Diese Website wird eingerichtet. Anmeldung, Dokumenten-Uploads und der Zugriff auf medizinische Unterlagen sind noch nicht freigeschaltet.' }}</p>
    </section>
    <section class="profile-choice" aria-labelledby="choice-heading">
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
    </section>
    <section class="privacy" aria-labelledby="privacy-heading">
        <h2 id="privacy-heading">{{ $english ? 'Your information is private' : 'Deine Daten sind privat' }}</h2>
        <p>{{ $english ? 'Your account uses your name and email address. Neither is displayed publicly. In an encrypted profile, readable medical content and your personal key are intended to stay on your device; our server stores encrypted content. Standard profiles use access-controlled server storage.' : 'Für dein Konto werden dein Name und deine E-Mail-Adresse verwendet. Beides wird nicht öffentlich angezeigt. Beim verschlüsselten Profil sollen lesbare medizinische Inhalte und dein persönlicher Schlüssel auf deinem Gerät bleiben; unser Server speichert verschlüsselte Inhalte. Standardprofile verwenden zugriffsgeschützten Serverspeicher.' }}</p>
    </section>
    <section class="architecture" aria-labelledby="architecture-heading">
        <h2 id="architecture-heading">{{ $english ? 'How xPA is designed' : 'So ist xPA aufgebaut' }}</h2>
        <p>{{ $english ? 'Our technology plan separates sign-in and permissions from record storage. Encrypted records are intended to be unlocked and searched on your own device.' : 'Unser Technikplan trennt Anmeldung und Berechtigungen von der Speicherung. Verschlüsselte Akten sollen auf deinem eigenen Gerät entsperrt und durchsucht werden.' }}</p>
        <figure class="stack-figure">
            <div class="stack-scroll" tabindex="0" role="region" aria-label="{{ $english ? 'Technology diagram, scroll horizontally on small screens' : 'Technikdiagramm, auf kleinen Bildschirmen horizontal scrollbar' }}">
                <img src="/assets/xpa-tech-stack-{{ $language }}.svg" alt="{{ $english ? 'Planned xPA architecture: browser search and encryption, Laravel, XvX identity, MySQL skill, two profile modes and backups' : 'Geplanter xPA-Aufbau: Suche und Verschlüsselung im Browser, Laravel, XvX-Identität, MySQL-Skill, zwei Profiltypen und Backups' }}" loading="lazy">
            </div>
            <figcaption>{{ $english ? 'Planning view. The internal area, encrypted profiles and local search are not available yet.' : 'Planungsansicht. Der interne Bereich, verschlüsselte Profile und die lokale Suche sind noch nicht verfügbar.' }}</figcaption>
        </figure>
    </section>
</main>
<footer>
    <div>xPA Open Health · {{ $english ? 'Development status' : 'Entwicklungsstand' }}</div>
    <a href="https://htki.de/">https://htki.de/</a>
    <div>GitHub: <a href="https://github.com/magnetix-cgn/xpa-open-health" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health</a></div>
    <div>{{ $english ? 'RFC Draft v0.1 · Review open' : 'RFC-Entwurf v0.1 · Review offen' }}: <a href="https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md</a></div>
    <div>{{ $english ? 'Comments' : 'Kommentare' }}: <a href="https://github.com/magnetix-cgn/xpa-open-health/issues/7" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health/issues/7</a></div>
</footer>
</body>
</html>
