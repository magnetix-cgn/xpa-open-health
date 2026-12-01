<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
$manifest = config('secondary_use_audio');
if (!is_array($manifest) || array_keys($manifest) !== ['de', 'en']) {
    throw new RuntimeException('Both narration languages are required.');
}

foreach (['de', 'en'] as $language) {
    $article = config('secondary_use.'.$language);
    $parts = [$article['title'], $article['intro']];
    foreach ($article['sections'] as $section) {
        $parts[] = $section['heading'];
        $parts[] = $section['text'];
    }
    $transcript = implode("\n\n", $parts)."\n";
    $audio = $manifest[$language];
    $media = public_path(ltrim($audio['src'], '/'));
    $textFile = public_path(ltrim($audio['transcript'], '/'));
    if (!is_file($media) || !is_file($textFile)
        || hash_file('sha256', $media) !== $audio['sha256']
        || hash('sha256', $transcript) !== $audio['source_sha256']
        || file_get_contents($textFile) !== $transcript
        || !str_ends_with($audio['src'], '.mp3')
        || $audio['duration'] <= 0 || $audio['ai_generated'] !== true) {
        throw new RuntimeException('Stale or incomplete article/audio/transcript: '.$language);
    }

    foreach (['/', '/secondary-use'] as $path) {
        $request = Request::create('https://xpa.htki.de'.$path.'?lang='.$language);
        $response = $kernel->handle($request);
        $html = $response->getContent();
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html);
        $xpath = new DOMXPath($document);
        if ($response->getStatusCode() !== 200
            || $xpath->evaluate('string(/html/@lang)') !== $language
            || str_contains($html, 'XPA')
            || $response->headers->get('X-Frame-Options') !== 'DENY'
            || $response->headers->getCookies() !== []) {
            throw new RuntimeException('Public content response failed: '.$path.' '.$language);
        }
        foreach ([
            'https://github.com/magnetix-cgn/xpa-open-health',
            'https://github.com/magnetix-cgn/xpa-open-health/issues',
            'https://github.com/magnetix-cgn/xpa-open-health/issues/7',
            'https://github.com/magnetix-cgn/xpa-open-health/blob/main/docs/rfcs/0001-stage-1-trusted-hosting.md',
        ] as $url) {
            if ($xpath->query('//a[@href="'.$url.'"]')->length < 1) {
                throw new RuntimeException('Missing project destination.');
            }
        }
        if ($path === '/secondary-use') {
            if (!str_contains($html, htmlspecialchars($article['intro'], ENT_QUOTES, 'UTF-8'))
                || $xpath->query('//audio[@controls]')->length !== 2
                || $xpath->query('//audio[@autoplay]')->length !== 0
                || $xpath->query('//audio[@preload="none"]/source[@type="audio/mpeg"]')->length !== 2) {
                throw new RuntimeException('Article and accessible audio controls failed.');
            }
            foreach ($manifest as $track) {
                if ($xpath->query('//audio/source[@src="'.$track['src'].'"]')->length !== 1
                    || !str_contains($html, $track['transcript'])) {
                    throw new RuntimeException('Language audio source or transcript missing.');
                }
            }
        } elseif ($xpath->query('//*[@id="roadmap"]')->length !== 1
            || $xpath->query('//*[@id="open-project"]')->length !== 1
            || !str_contains($html, $language === 'de' ? 'Was kann xPA heute?' : 'What can xPA do today?')) {
            throw new RuntimeException('Roadmap or contribution section missing.');
        }
        $kernel->terminate($request, $response);
    }
}
echo "Passed: DE/EN roadmap/article, two manual audio controls, project links and exact transcript/media hashes.\n";
