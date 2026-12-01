<?php

use Illuminate\Http\Request;

$blogAudio = config('blog_audio');
$blockKeys = ['survey', 'section-1', 'section-2', 'section-3', 'section-4', 'sources'];
if (!is_array($blogAudio) || array_keys($blogAudio['full'] ?? []) !== ['de', 'en']
    || array_keys($blogAudio['sections'] ?? []) !== $blockKeys) {
    throw new RuntimeException('Complete bilingual blog narration is required.');
}

foreach (['de', 'en'] as $language) {
    $article = config('blog.'.$language);
    $articleHash = hash('sha256', json_encode($article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    if (($blogAudio['article_sha256'][$language] ?? null) !== $articleHash) {
        throw new RuntimeException('Blog narration is stale for '.$language);
    }
    $opening = [$article['title'], $article['intro'], $article['summary'], $article['table_caption']];
    foreach ($article['rows'] as $row) {
        array_push($opening, ...$row);
    }
    $texts = ['survey' => implode("\n\n", $opening)."\n"];
    foreach ($article['sections'] as $index => $section) {
        $texts['section-'.($index + 1)] = implode("\n\n", [$section['title'], ...$section['paragraphs']])."\n";
    }
    $texts['sources'] = implode("\n\n", [$article['sources_title'], $article['sources_intro'], ...array_column($article['sources'], 'label')])."\n";
    $texts['full'] = implode("\n\n", array_map('trim', $texts))."\n";
    foreach ($texts as $key => $text) {
        $track = $key === 'full' ? $blogAudio['full'][$language] : $blogAudio['sections'][$key][$language];
        if (!str_starts_with($track['src'] ?? '', '/media/blog-epa/')
            || !str_ends_with($track['src'], '.mp3')
            || !str_starts_with($track['transcript'] ?? '', '/media/blog-epa/')
            || !is_file(public_path(ltrim($track['src'], '/')))
            || !is_file(public_path(ltrim($track['transcript'], '/')))
            || hash_file('sha256', public_path(ltrim($track['src'], '/'))) !== $track['sha256']
            || hash('sha256', $text) !== $track['source_sha256']
            || file_get_contents(public_path(ltrim($track['transcript'], '/'))) !== $text
            || ($track['duration'] ?? 0) <= 0
            || ($track['voice'] ?? null) !== 'cedar'
            || ($track['ai_generated'] ?? false) !== true) {
            throw new RuntimeException('Mismatched blog narration: '.$key.' '.$language);
        }
    }

    foreach (['/blog' => 2, '/blog/epa-widerspruch-zahlen' => 14] as $path => $count) {
        $request = Request::create('https://xpa.htki.de'.$path.'?lang='.$language);
        $response = $kernel->handle($request);
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
        $xpath = new DOMXPath($document);
        if ($response->getStatusCode() !== 200 || $response->headers->getCookies() !== []
            || $xpath->query('//audio[@controls and @preload="none"]')->length !== $count
            || $xpath->query('//audio[@autoplay]')->length !== 0
            || $xpath->query('//audio/source[@type="audio/mpeg"]')->length !== $count
            || !str_contains($response->getContent(), 'Version 1.1')) {
            throw new RuntimeException('Blog audio controls failed: '.$path.' '.$language);
        }
        foreach (['de', 'en'] as $trackLanguage) {
            $tracks = [$blogAudio['full'][$trackLanguage]];
            if ($count === 14) {
                foreach ($blockKeys as $key) {
                    $tracks[] = $blogAudio['sections'][$key][$trackLanguage];
                }
            }
            foreach ($tracks as $track) {
                $source = $xpath->query('//audio/source[@src="'.$track['src'].'"]')->item(0);
                $label = $source?->parentNode?->getAttribute('aria-labelledby');
                if ($source === null || !$label || $xpath->query('//*[@id="'.$label.'"]')->length !== 1
                    || $xpath->query('//a[@href="https://xpa.htki.de'.$track['transcript'].'"]')->length !== 1
                    || $xpath->query('//a[contains(@class,"whatsapp-share") and contains(@href,"'.rawurlencode('https://xpa.htki.de'.$track['src']).'")]')->length !== 1) {
                    throw new RuntimeException('Blog track, transcript or share control missing.');
                }
            }
        }
        $kernel->terminate($request, $response);
    }
}
echo "Passed: bilingual blog/card and six section players, source freshness, full transcripts and exact MP3 hashes.\n";
