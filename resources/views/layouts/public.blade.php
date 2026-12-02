@php
    $english = $language === 'en';
    $indexable = in_array('/'.ltrim(request()->path(), '/'), config('seo.public_paths'), true);
    $seoTitle = $pageTitle ?? config('seo.title.'.$language);
    $seoDescription = $description ?? config('seo.description.'.$language);
    $canonical = 'https://xpa.htki.de'.($pagePath ?? '/').'?lang='.$language;
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite', '@id' => 'https://xpa.htki.de/#website',
                'url' => 'https://xpa.htki.de/', 'name' => 'xPA Open Health',
                'alternateName' => ['xPA', 'XPA', 'X-Ray Papa Alpha'], 'inLanguage' => ['de', 'en'],
            ],
            [
                '@type' => 'WebPage', '@id' => $canonical.'#webpage', 'url' => $canonical,
                'name' => $seoTitle, 'description' => $seoDescription, 'inLanguage' => $language,
                'isPartOf' => ['@id' => 'https://xpa.htki.de/#website'],
            ],
        ],
    ];
@endphp
<!doctype html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="{{ $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta property="og:type" content="{{ ($isArticle ?? isset($article)) ? 'article' : 'website' }}">
    <meta property="og:site_name" content="xPA Open Health">
    <meta property="og:url" content="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang={{ $language }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:locale" content="{{ $english ? 'en_US' : 'de_DE' }}">
    <meta property="og:locale:alternate" content="{{ $english ? 'de_DE' : 'en_US' }}">
    <meta property="og:image" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">
    <meta property="og:image:secure_url" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="xPA Open Health with a heart, doctor and pharmacy illustration">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://xpa.htki.de/assets/xpa-share-cce05fb24c956caf.png">

    <link rel="canonical" href="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang={{ $language }}">
    @if($indexable)
    <link rel="alternate" hreflang="de" href="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang=de">
    <link rel="alternate" hreflang="en" href="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang=en">
    <link rel="alternate" hreflang="x-default" href="https://xpa.htki.de{{ $pagePath ?? '/' }}?lang=de">
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
    @endif
    <link rel="stylesheet" href="/assets/xpa.css?v={{ config('xpa.release') }}">
</head>
<body>
<header>
    <div class="brand">xPA / OPEN HEALTH</div>
    <nav class="primary-nav" aria-label="{{ $english ? 'Main navigation' : 'Hauptnavigation' }}">
        <a href="/?lang={{ $language }}" @if(request()->is('/')) aria-current="page" @endif>{{ $english ? 'Home' : 'Start' }}</a>
        <a href="/blog?lang={{ $language }}" @if(request()->is('blog*')) aria-current="{{ request()->is('blog') ? 'page' : 'true' }}" @endif>Blog</a>
    </nav>
    <nav class="language-switcher" aria-label="{{ $english ? 'Language' : 'Sprache' }}">
        <a href="{{ request()->getSchemeAndHttpHost() }}{{ $pagePath ?? '/' }}?lang=en" lang="en" hreflang="en" aria-label="English" @if($english) aria-current="page" @endif>EN</a>
        <a href="{{ request()->getSchemeAndHttpHost() }}{{ $pagePath ?? '/' }}?lang=de" lang="de" hreflang="de" aria-label="Deutsch" @if(!$english) aria-current="page" @endif>DE</a>
    </nav>
    <a class="epa-opt-out" href="/?lang={{ $language }}#epa-objection">Opt-Out ePA</a>
</header>
<main>
@yield('content')
</main>
<footer>
    <div>Newsletter: <a href="https://xpa.htki.de/newsletter?lang={{ $language }}">https://xpa.htki.de/newsletter?lang={{ $language }}</a></div>
    <div>xPA Open Health · {{ $english ? 'Development status' : 'Entwicklungsstand' }}</div>
    <a href="https://htki.de/">https://htki.de/</a>
    <div>GitHub: <a href="https://github.com/magnetix-cgn/xpa-open-health" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health</a></div>
    <div>{{ $english ? 'RFC Draft v0.2 · Review open' : 'RFC-Entwurf v0.2 · Review offen' }}: <a href="https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md</a></div>
    <div>{{ $english ? 'Comments' : 'Kommentare' }}: <a href="https://github.com/magnetix-cgn/xpa-open-health/issues/7" rel="noopener noreferrer">https://github.com/magnetix-cgn/xpa-open-health/issues/7</a></div>
</footer>
<script src="/assets/xpa-audio.js" defer></script>
</body>
</html>
