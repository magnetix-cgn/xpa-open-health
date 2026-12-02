@extends('layouts.public')
@php($english = $language === 'en')
@section('content')
<article class="blog-article" aria-labelledby="article-title">
    <span class="badge">{{ $english ? 'Guest commentary · Satire / Opinion' : 'Gastbeitrag · Satire / Meinung' }}</span>
    <h1 id="article-title">{{ $article['title'] }}</h1>
    <p class="blog-meta">{{ $article['byline'] }}<br><time datetime="2026-12-02">{{ $english ? '2 December 2026' : '2. Dezember 2026' }}</time> · Version 1.1</p>
    <p class="lead">{{ $article['intro'] }}</p>
    @include('partials.article-share', ['articleShareTitle' => $article['title'], 'articleSharePath' => $pagePath])
    <aside class="blog-summary" aria-labelledby="editorial-note-title">
        <h2 id="editorial-note-title">{{ $english ? 'Editorial note · Current development status' : 'Redaktioneller Hinweis · Aktueller Entwicklungsstand' }}</h2>
        <p>{{ $article['editorial_note'] }}</p>
        <p><a href="https://xpa.htki.de/health">https://xpa.htki.de/health</a></p>
    </aside>
    @include('partials.article-audio', [
        'audio' => config('guest_commentary_audio.full'),
        'audioPrefix' => 'guest-commentary-audio',
        'audioDescription' => $english
            ? 'AI-generated reading of the complete guest commentary, including the editorial note. Choose German or English and press play. The text transcripts contain the exact narration.'
            : 'KI-generierte Lesung des vollständigen Gastbeitrags einschließlich des redaktionellen Hinweises. Wähle Deutsch oder Englisch und drücke die Wiedergabetaste. Die Texttranskripte enthalten den genauen Sprechertext.',
    ])
    <div class="guest-commentary-text article-section">
        @foreach($article['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
    </div>
    <p><a href="https://xpa.htki.de/blog?lang={{ $language }}">https://xpa.htki.de/blog?lang={{ $language }}</a></p>
</article>
@endsection
