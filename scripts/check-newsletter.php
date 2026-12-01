<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

require __DIR__.'/../vendor/autoload.php';

function verify(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
foreach (['de', 'en'] as $language) {
    $app = require __DIR__.'/../bootstrap/app.php';
    $kernel = $app->make(Kernel::class);
    $kernel->bootstrap();
    // Synthetic checks never contact Listmonk or persist test addresses.
    config(['cache.default' => 'array', 'cache.stores.array' => ['driver' => 'array'], 'session.driver' => 'array']);
    Http::preventStrayRequests();
    Http::fake([config('newsletter.endpoint') => Http::response(['data' => ['has_optin' => true]])]);
    $cookies = [];
    $call = function (string $method, array $data = []) use ($kernel, $language, &$cookies) {
        $request = Request::create('https://xpa.htki.de/newsletter?lang='.$language, $method, $data, $cookies);
        $response = $kernel->handle($request);
        foreach ($response->headers->getCookies() as $cookie) {
            verify($cookie->getPath() === '/newsletter' && $cookie->isSecure(), 'Cookie scope/security');
            $cookies[$cookie->getName()] = $cookie->getValue();
        }
        $kernel->terminate($request, $response);

        return $response;
    };
    $page = $call('GET');
    verify($page->getStatusCode() === 200, 'Signup page');
    verify(str_contains($page->headers->get('Content-Security-Policy'), "form-action 'self'"), 'Form CSP');
    $document = new DOMDocument();
    @$document->loadHTML('<?xml encoding="utf-8" ?>'.$page->getContent());
    $xpath = new DOMXPath($document);
    $token = $xpath->query('//input[@name="_token"]')->item(0)?->getAttribute('value');
    verify(is_string($token) && strlen($token) > 20, 'CSRF token');
    verify($xpath->query('//input[@name="privacy"][@required][not(@checked)]')->length === 1, 'Explicit consent');
    verify($xpath->query('//input[@name="email"][@type="email"][@required]')->length === 1, 'Email input');
    verify($xpath->query('//html[@lang="'.$language.'"]')->length === 1, 'Page language');

    $valid = ['_token' => $token, 'email' => 'synthetic@example.org', 'privacy' => '1'];
    verify($call('POST', array_diff_key($valid, ['_token' => true]))->getStatusCode() === 419, 'CSRF rejection');
    foreach ([['email' => 'invalid'], ['privacy' => '0'], ['website' => 'bot'], ['email' => ['invalid']]] as $invalid) {
        verify($call('POST', array_replace($valid, $invalid))->getStatusCode() === 302, 'Validation redirect');
        verify(Http::recorded()->isEmpty(), 'Unexpected provider request');
    }
    verify($call('POST', $valid)->getStatusCode() === 302, 'Successful subscription redirect');
    verify(Http::recorded(fn($request) => $request->url() === config('newsletter.endpoint')
        && $request['email'] === 'synthetic@example.org'
        && $request['list_uuids'] === [config('newsletter.list_uuid')])->count() === 1, 'Dedicated list request');
    verify(str_contains($call('GET')->getContent(), $language === 'en' ? 'Please check your inbox' : 'Bitte prüfe dein Postfach'), 'Success feedback');

    foreach ([[200, ['data' => ['has_optin' => false]], true], [200, ['data' => true], false], [503, [], false]] as [$status, $body, $success]) {
        $key = 'newsletter:email:'.hash_hmac('sha256', 'synthetic@example.org', config('app.key'));
        RateLimiter::clear($key);
        Http::swap(new Illuminate\Http\Client\Factory());
        Http::preventStrayRequests();
        Http::fake([config('newsletter.endpoint') => Http::response($body, $status)]);
        $call('POST', $valid);
        $html = $call('GET')->getContent();
        verify(str_contains($html, $success
            ? ($language === 'en' ? 'Please check your inbox' : 'Bitte prüfe dein Postfach')
            : ($language === 'en' ? 'Signup is currently unavailable' : 'Die Anmeldung ist derzeit nicht verfügbar')), 'Provider response handling');
        verify(!str_contains($html, 'synthetic@example.org'), 'No reflected address');
    }
    $ipKey = 'newsletter:ip:'.hash_hmac('sha256', '127.0.0.1', config('app.key'));
    RateLimiter::clear($ipKey);
    $emailKey = 'newsletter:email:'.hash_hmac('sha256', 'synthetic@example.org', config('app.key'));
    RateLimiter::clear($emailKey);
    Http::swap(new Illuminate\Http\Client\Factory());
    Http::preventStrayRequests();
    Http::fake([config('newsletter.endpoint') => Http::failedConnection()]);
    $call('POST', $valid);
    verify(str_contains($call('GET')->getContent(), $language === 'en'
        ? 'Signup is currently unavailable' : 'Die Anmeldung ist derzeit nicht verfügbar'), 'Connection failure feedback');
    RateLimiter::clear($emailKey);
    for ($i = 0; $i < 3; $i++) {
        RateLimiter::hit($emailKey, 3600);
    }
    Http::swap(new Illuminate\Http\Client\Factory());
    Http::preventStrayRequests();
    Http::fake();
    $call('POST', $valid);
    verify(Http::recorded()->isEmpty(), 'Unexpected provider request');
    verify(str_contains($call('GET')->getContent(), $language === 'en' ? 'in an hour' : 'in einer Stunde'), 'Email rate limit');
    RateLimiter::clear($emailKey);
    for ($i = 0; $i < 10; $i++) {
        RateLimiter::hit($ipKey, 3600);
    }
    $call('POST', $valid);
    verify(Http::recorded()->isEmpty(), 'Unexpected provider request');
    verify(str_contains($call('GET')->getContent(), $language === 'en' ? 'Too many attempts' : 'Zu viele Versuche'), 'IP rate limit');
}

echo "Passed: bilingual signup, scoped cookies, CSRF, explicit consent, validation, dedicated list, provider responses, private feedback and rate limits. No mail sent.\n";

} catch (Throwable $error) {
    fwrite(STDERR, 'Newsletter check failed: '.$error->getMessage()."\n");
    exit(1);
}
