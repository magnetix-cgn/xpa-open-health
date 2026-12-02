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
$sections = config('section_audio');
$sectionKeys = ['status', 'roadmap', 'open-project', 'profiles', 'privacy', 'architecture', 'rfc'];
if (!is_array($sections) || array_keys($sections) !== $sectionKeys) {
    throw new RuntimeException('Every public section needs German and English narration.');
}

function sectionTranscript(DOMXPath $xpath, DOMNode $container): string
{
    $copy = $container->cloneNode(true);
    $excluded = './/a | .//*[contains(concat(" ", normalize-space(@class), " "), " project-links ")]'
        .' | .//*[contains(concat(" ", normalize-space(@class), " "), " stack-scroll ")]';
    foreach ($xpath->query($excluded, $copy) as $node) {
        $node->parentNode?->removeChild($node);
    }
    $lines = [];
    foreach ($xpath->query('.//*[self::h2 or self::h3 or self::p or self::li or self::figcaption]', $copy) as $node) {
        if ($xpath->query('ancestor::p | ancestor::li | ancestor::figcaption', $node)->length > 0) {
            continue;
        }
        $parts = [];
        foreach ($xpath->query('.//text()', $node) as $textNode) {
            $parts[] = $textNode->textContent;
        }
        $text = trim(preg_replace('/\s+/u', ' ', implode(' ', $parts)));
        if ($text !== '') {
            $lines[] = $text;
        }
    }
    return implode("\n\n", $lines)."\n";
}

foreach (['de', 'en'] as $language) {
    foreach (['secondary_use', 'xpa_introduction'] as $articleKey) {
        $article = config($articleKey.'.'.$language);
        $manifest = config($articleKey.'_audio');
        if (!is_array($manifest) || array_keys($manifest) !== ['de', 'en']) {
            throw new RuntimeException('Both introduction/article languages are required.');
        }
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

    }

    foreach (['/', '/secondary-use', '/about-xpa'] as $path) {
        $request = Request::create('https://xpa.htki.de'.$path.'?lang='.$language);
        $response = $kernel->handle($request);
        $html = $response->getContent();
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html);
        $xpath = new DOMXPath($document);
        if ($response->getStatusCode() !== 200
            || $xpath->evaluate('string(/html/@lang)') !== $language
            || str_contains($xpath->evaluate('string(/html/body)'), 'XPA')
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
        if ($path !== '/') {
            $articleKey = $path === '/about-xpa' ? 'xpa_introduction' : 'secondary_use';
            $article = config($articleKey.'.'.$language);
            $manifest = config($articleKey.'_audio');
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
        if ($path === '/') {
            if ($xpath->query('//details[@data-audio-section]')->length !== count($sectionKeys)
                || $xpath->query('//audio[@controls and @preload="none"]')->length !== 16
                || $xpath->query('//audio[@autoplay]')->length !== 0) {
                throw new RuntimeException('Section players are incomplete or autoplay is enabled.');
            }
            foreach (config('xpa_introduction_audio') as $track) {
                if ($xpath->query('//*[@id="about-xpa"]//audio/source[@src="'.$track['src'].'"]')->length !== 1) {
                    throw new RuntimeException('Full introduction narration is missing from the homepage.');
                }
            }
            foreach ($sectionKeys as $key) {
                $container = $xpath->query('//*[@data-narration="'.$key.'"]')->item(0);
                if (!$container || array_keys($sections[$key]) !== ['de', 'en']) {
                    throw new RuntimeException('Section narration source/languages missing: '.$key);
                }
                $text = sectionTranscript($xpath, $container);
                $track = $sections[$key][$language];
                if (hash('sha256', $text) !== $track['source_sha256']
                    || file_get_contents(public_path(ltrim($track['transcript'], '/'))) !== $text
                    || hash_file('sha256', public_path(ltrim($track['src'], '/'))) !== $track['sha256']
                    || $track['duration'] <= 0 || $track['ai_generated'] !== true
                    || $xpath->query('//audio/source[@src="'.$track['src'].'"]')->length !== 1) {
                    throw new RuntimeException('Stale or mismatched section narration: '.$key.' '.$language);
                }
            }
        }
        $kernel->terminate($request, $response);
    }
}
echo "Passed: DE/EN public pages, full introduction, seven bilingual section players, article controls and exact source/transcript/media hashes.\n";
require __DIR__.'/check-blog-audio.php';
require __DIR__.'/check-guest-commentary-audio.php';
