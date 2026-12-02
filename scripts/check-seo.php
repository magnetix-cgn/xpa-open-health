<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
$paths = config('seo.public_paths');
$expectedUrls = [];

foreach ($paths as $path) {
    foreach (['de', 'en'] as $language) {
        $url = 'https://xpa.htki.de'.$path.'?lang='.$language;
        $expectedUrls[] = $url;
        $request = Request::create($url);
        $response = $kernel->handle($request);
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent());
        $xpath = new DOMXPath($document);
        $canonical = $xpath->query('//link[@rel="canonical"]')->item(0)?->getAttribute('href');
        $robots = $xpath->query('//meta[@name="robots"]')->item(0)?->getAttribute('content');
        $script = $xpath->query('//script[@type="application/ld+json"]')->item(0)?->textContent;
        $schema = json_decode($script ?? '', true, 512, JSON_THROW_ON_ERROR);
        if ($response->getStatusCode() !== 200 || $canonical !== $url
            || $robots !== 'index, follow, max-image-preview:large'
            || $response->headers->get('X-Robots-Tag') !== 'index, follow'
            || ($schema['@graph'][1]['url'] ?? null) !== $url
            || ($schema['@graph'][1]['inLanguage'] ?? null) !== $language
            || $document->documentElement->getAttribute('lang') !== $language
            || $response->headers->getCookies() !== []) {
            throw new RuntimeException('Public search metadata failed: '.$url);
        }
        foreach (['de', 'en', 'x-default'] as $alternate) {
            $href = $xpath->query('//link[@rel="alternate"][@hreflang="'.$alternate.'"]')
                ->item(0)?->getAttribute('href');
            if ($href !== 'https://xpa.htki.de'.$path.'?lang='.($alternate === 'en' ? 'en' : 'de')) {
                throw new RuntimeException('Language alternate failed: '.$url);
            }
        }
        $kernel->terminate($request, $response);
    }
}

$request = Request::create('https://xpa.htki.de/sitemap.xml');
$response = $kernel->handle($request);
$sitemap = new DOMDocument();
if ($response->getStatusCode() !== 200 || !$sitemap->loadXML($response->getContent())
    || !str_starts_with($response->headers->get('Content-Type'), 'application/xml')) {
    throw new RuntimeException('Sitemap response/XML failed');
}
$xpath = new DOMXPath($sitemap);
$xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
$xpath->registerNamespace('x', 'http://www.w3.org/1999/xhtml');
$urls = array_map(fn ($node) => $node->textContent, iterator_to_array($xpath->query('//s:loc')));
if ($urls !== $expectedUrls || $xpath->query('//x:link')->length !== count($expectedUrls) * 3) {
    throw new RuntimeException('Sitemap URL/language coverage failed');
}
$kernel->terminate($request, $response);

foreach (['/health', '/newsletter?lang=de', '/newsletter?lang=en', '/login', '/documents', '/blog/missing'] as $path) {
    $request = Request::create('https://xpa.htki.de'.$path);
    $response = $kernel->handle($request);
    if ($response->headers->get('X-Robots-Tag') !== 'noindex, nofollow') {
        throw new RuntimeException('Non-public index exclusion failed: '.$path);
    }
    if (str_starts_with($path, '/newsletter')
        && (!str_contains($response->getContent(), 'content="noindex, nofollow"')
            || str_contains($response->getContent(), 'application/ld+json'))) {
        throw new RuntimeException('Newsletter search metadata failed');
    }
    $kernel->terminate($request, $response);
}

foreach (['/?lang=en', '/blog/epa-nein-danke?lang=de', '/sitemap.xml', '/llms.txt'] as $path) {
    $response = $kernel->handle(Request::create('https://xpa.eventhacker.de'.$path));
    if ($response->getStatusCode() !== 308
        || $response->headers->get('Location') !== 'https://xpa.htki.de'.$path) {
        throw new RuntimeException('Canonical host redirect failed: '.$path);
    }
}

echo 'Passed: '.count($expectedUrls).' public language URLs, canonical/hreflang/JSON-LD, sitemap, index exclusions and alternate host redirects.'.PHP_EOL;
