<?php

use Illuminate\Http\Request;

$narration = config('guest_commentary_audio');
if (array_keys($narration['full'] ?? []) !== ['de', 'en']) {
    throw new RuntimeException('Bilingual guest-commentary narration is required.');
}
foreach (['de', 'en'] as $language) {
    $article = config('guest_commentary.'.$language);
    $note = $language === 'en' ? 'Editorial note. Current development status.' : 'Redaktioneller Hinweis. Aktueller Entwicklungsstand.';
    $text = implode("\n\n", [$article['title'], $article['byline'], $article['intro'], $note, $article['editorial_note'], ...$article['paragraphs']])."\n";
    $track = $narration['full'][$language];
    if (($narration['article_sha256'][$language] ?? null) !== hash('sha256', json_encode($article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
        || hash('sha256', $text) !== $track['source_sha256']
        || file_get_contents(public_path(ltrim($track['transcript'], '/'))) !== $text
        || hash_file('sha256', public_path(ltrim($track['src'], '/'))) !== $track['sha256']
        || filesize(public_path(ltrim($track['src'], '/'))) !== $track['bytes']
        || $track['duration'] <= 0 || $track['voice'] !== 'cedar' || $track['ai_generated'] !== true) {
        throw new RuntimeException('Stale or mismatched guest-commentary narration: '.$language);
    }
    $request = Request::create('https://xpa.htki.de/blog/epa-nein-danke?lang='.$language);
    $response = $kernel->handle($request);
    $document = new DOMDocument();
    @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
    $xpath = new DOMXPath($document);
    if ($response->getStatusCode() !== 200 || $response->headers->getCookies() !== []
        || $xpath->query('//audio[@controls and @preload="none"]')->length !== 2
        || $xpath->query('//audio[@autoplay]')->length !== 0
        || !str_contains($response->getContent(), 'Version 1.1')) {
        throw new RuntimeException('Guest-commentary audio controls failed.');
    }
    foreach ($narration['full'] as $item) {
        $source = $xpath->query('//audio/source[@src="'.$item['src'].'" and @type="audio/mpeg"]')->item(0);
        $label = $source?->parentNode?->getAttribute('aria-labelledby');
        if (!$source || !$label || $xpath->query('//*[@id="'.$label.'"]')->length !== 1
            || $xpath->query('//a[@href="https://xpa.htki.de'.$item['transcript'].'"]')->length !== 1
            || $xpath->query('//a[contains(@class,"whatsapp-share") and contains(@href,"'.rawurlencode('https://xpa.htki.de'.$item['src']).'")]')->length !== 1) {
            throw new RuntimeException('Guest-commentary source, transcript or share control missing.');
        }
    }
    foreach ($article['paragraphs'] as $paragraph) {
        if (!str_contains($response->getContent(), htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'))) {
            throw new RuntimeException('Guest commentary text changed.');
        }
    }
    $kernel->terminate($request, $response);
}
echo "Passed: bilingual guest commentary, accessible players, complete transcripts, source freshness and exact MP3 hashes.\n";
