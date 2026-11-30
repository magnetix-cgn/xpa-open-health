<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$checks = [
    ['/', 200, 'Die Patientenakte ist noch nicht verfügbar.'],
    ['/?lang=en', 200, 'The patient record is not yet available.'],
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
echo "Passed: DE, EN, unavailable login/documents, response headers and exact release health.\n";
