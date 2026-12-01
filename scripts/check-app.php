<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$checks = [
    ['/', 200, 'Die Patientenakte ist noch nicht verfügbar.'],
    ['/?lang=en', 200, 'The patient record is not yet available.'],
    ['/blog', 200, 'Recherche, Quellen und Einordnung'],
    ['/blog?lang=en', 200, 'Research, sources and context'],
    ['/blog/epa-widerspruch-zahlen', 200, 'keine amtliche Gesamtzählung'],
    ['/blog/epa-widerspruch-zahlen?lang=en', 200, 'not an administrative national count'],
    ['/blog/unknown', 404, null],
    ['/login', 404, null],
    ['/documents', 404, null],
];

foreach ($checks as [$path, $status, $text]) {
    $request = Request::create('https://xpa.htki.de'.$path);
    $response = $kernel->handle($request);
    if ($response->getStatusCode() !== $status
        || ($text !== null && !str_contains($response->getContent(), $text))
        || $response->headers->get('X-Frame-Options') !== 'DENY'
        || $response->headers->getCookies() !== []) {
        fwrite(STDERR, "Application check failed: $path\n");
        exit(1);
    }
    if ($status === 200) {
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent());
        $xpath = new DOMXPath($document);
        $language = str_contains($path, 'lang=en') ? 'en' : 'de';
        $blogLink = $xpath->query('//nav[@class="primary-nav"]/a[@href="/blog?lang='.$language.'"]');
        if ($blogLink->length !== 1 || trim($blogLink->item(0)->textContent) !== 'Blog') {
            throw new RuntimeException('Blog navigation missing: '.$path);
        }
        if (str_starts_with($path, '/blog')) {
            $pagePath = str_starts_with($path, '/blog/epa-') ? '/blog/epa-widerspruch-zahlen' : '/blog';
            $canonical = $xpath->query('//link[@rel="canonical"]')->item(0)?->getAttribute('href');
            $alternate = $language === 'en' ? 'de' : 'en';
            $switch = $xpath->query('//nav[@class="language-switcher"]/a[@hreflang="'.$alternate.'"]')->item(0);
            if ($canonical !== 'https://xpa.htki.de'.$pagePath.'?lang='.$language
                || $switch?->getAttribute('href') !== 'https://xpa.htki.de'.$pagePath.'?lang='.$alternate
                || $xpath->query('//h1')->length !== 1) {
                throw new RuntimeException('Blog metadata/language navigation failed: '.$path);
            }
            if (str_starts_with($path, '/blog/epa-')
                && ($xpath->query('//table/caption')->length !== 1
                    || $xpath->query('//table/tbody/tr')->length !== 3
                    || $xpath->query('//ol[@class="blog-sources"]/li/a')->length !== 4)) {
                throw new RuntimeException('Article table/sources missing: '.$path);
            }
        }
    }
    $kernel->terminate($request, $response);
}

$request = Request::create('https://xpa.htki.de/health');
$response = $kernel->handle($request);
$health = json_decode($response->getContent(), true);
if ($response->getStatusCode() !== 200
    || ($health['service'] ?? null) !== 'xpa-open-health'
    || ($health['stage'] ?? null) !== 'hosting-bootstrap'
    || ($health['patient_records_available'] ?? null) !== false
    || ($health['release'] ?? null) !== ($argv[1] ?? 'development')) {
    fwrite(STDERR, "Health/release check failed.\n");
    exit(1);
}
$kernel->terminate($request, $response);
$redirect = $kernel->handle(Request::create('https://xpa.eventhacker.de/?lang=en'));
if ($redirect->getStatusCode() !== 308
    || $redirect->headers->get('Location') !== 'https://xpa.htki.de/?lang=en') {
    fwrite(STDERR, "Canonical hostname redirect failed.\n");
    exit(1);
}
echo "Passed: DE/EN home and blog, article sources/table, language navigation, unavailable patient routes, response headers and exact release health.\n";
