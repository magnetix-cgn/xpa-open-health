@php($english = $language === 'en')
<!doctype html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $pageTitle ?? 'xPA Open Health' }}</title>
    <meta name="description" content="{{ $description ?? ($english ? 'Your data is yours. Local, on your own server, or hosted by us - you choose. xPA Open Health is in development.' : 'Deine Daten gehören dir. Lokal, auf deinem eigenen Server oder bei uns – du entscheidest. xPA Open Health ist in Entwicklung.') }}">
    <meta property="og:type" content="{{ isset($article) ? 'article' : 'website' }}">
    <meta property="og:site_name" content="xPA Open Health">
    <meta property="og:url" content="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang={{ $language }}">
    <meta property="og:title" content="{{ $pageTitle ?? ('xPA Open Health · '.($english ? 'Your data is yours.' : 'Deine Daten gehören dir.')) }}">
    <meta property="og:description" content="{{ $description ?? ($english ? 'Local, on your own server, or hosted by us - you choose. xPA Open Health is in development.' : 'Lokal, auf deinem eigenen Server oder bei uns – du entscheidest. xPA Open Health ist in Entwicklung.') }}">
    <meta property="og:image" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">
    <meta property="og:image:secure_url" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="xPA Open Health with a heart, doctor and pharmacy illustration">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">

    <link rel="canonical" href="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang={{ $language }}">
    <link rel="stylesheet" href="/assets/xpa.css">
</head>
<body>
<header>
    <div class="brand">xPA / OPEN HEALTH</div>
    <nav aria-label="{{ $english ? 'Language' : 'Sprache' }}">
        <a href="{{ request()->getSchemeAndHttpHost() }}{{ $pagePath ?? '/' }}?lang=de" lang="de" @if(!$english) aria-current="page" @endif>{{ request()->getSchemeAndHttpHost() }}{{ $pagePath ?? '/' }}?lang=de</a>
        <a href="{{ request()->getSchemeAndHttpHost() }}{{ $pagePath ?? '/' }}?lang=en" lang="en" @if($english) aria-current="page" @endif>{{ request()->getSchemeAndHttpHost() }}{{ $pagePath ?? '/' }}?lang=en</a>
    </nav>
</header>
<main>
@yield('content')
</main>
<footer>
    <div>xPA Open Health · {{ $english ? 'Development status' : 'Entwicklungsstand' }}</div>
    <a href="https://htki.de/">https://htki.de/</a>
    <div>GitHub: <a href="https://github.com/magnetix-cgn/xpa-open-health" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health</a></div>
    <div>{{ $english ? 'RFC Draft v0.2 · Review open' : 'RFC-Entwurf v0.2 · Review offen' }}: <a href="https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md</a></div>
    <div>{{ $english ? 'Comments' : 'Kommentare' }}: <a href="https://github.com/magnetix-cgn/xpa-open-health/issues/7" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health/issues/7</a></div>
</footer>
<script src="/assets/xpa-audio.js" defer></script>
</body>
</html>
