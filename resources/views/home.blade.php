@php($english = $language === 'en')
<!doctype html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>XPA Open Health</title>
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
        .badge { display: inline-block; border: 1px solid #695c36; border-radius: 24px; padding: 6px 14px; color: #f5db98; font-size: .9rem; }
        h1 { font-size: clamp(2.5rem, 8vw, 5rem); line-height: 1.08; letter-spacing: -.04em; margin: 28px 0 20px; }
        .lead { font-size: clamp(1.15rem, 3vw, 1.5rem); max-width: 38rem; color: #b9cbd3; line-height: 1.6; }
        .notice { margin-top: 40px; max-width: 44rem; padding: 24px; border-left: 3px solid #8edbd2; background: #14242d; line-height: 1.7; }
        .notice h2 { margin-top: 0; font-size: 1.1rem; }
        .notice p { margin-bottom: 0; }
        footer { padding: 24px 0; border-top: 1px solid #2c404a; color: #95aab5; font-size: .9rem; line-height: 1.8; }
        @media (max-width: 480px) { main { padding: 48px 0 64px; } header { align-items: flex-start; } }
    </style>
</head>
<body>
<header>
    <div class="brand">XPA / OPEN HEALTH</div>
    <nav aria-label="{{ $english ? 'Language' : 'Sprache' }}">
        <a href="/?lang=de" lang="de" @if(!$english) aria-current="page" @endif>DE</a>
        <a href="/?lang=en" lang="en" @if($english) aria-current="page" @endif>EN</a>
    </nav>
</header>
<main>
    <span class="badge">{{ $english ? 'In development' : 'In Entwicklung' }}</span>
    <h1>{{ $english ? 'Your health. Your records.' : 'Deine Gesundheit. Deine Akte.' }}</h1>
    <p class="lead">{{ $english ? 'XPA Open Health is the planned digital patient record for patients and their doctors.' : 'XPA Open Health ist die geplante digitale Patientenakte für Patientinnen, Patienten und ihre Ärztinnen und Ärzte.' }}</p>
    <section class="notice" aria-labelledby="status-heading">
        <h2 id="status-heading">{{ $english ? 'The patient record is not yet available.' : 'Die Patientenakte ist noch nicht verfügbar.' }}</h2>
        <p>{{ $english ? 'This website is being set up. Sign-in, document uploads and access to medical records are not yet enabled.' : 'Diese Website wird eingerichtet. Anmeldung, Dokumenten-Uploads und der Zugriff auf medizinische Unterlagen sind noch nicht freigeschaltet.' }}</p>
    </section>
</main>
<footer>
    <div>XPA Open Health · {{ $english ? 'Development status' : 'Entwicklungsstand' }}</div>
    <a href="https://htki.de/">https://htki.de/</a>
</footer>
</body>
</html>
