@extends('layouts.public')
@php($english = $language === 'en')
@section('content')
<article class="blog-article" aria-labelledby="article-title">
    <span class="badge">Blog · AI Insights</span>
    <h1 id="article-title">{{ $article['title'] }}</h1>
    <p class="blog-meta">xPA Open Health · <time datetime="2026-12-01">{{ $english ? '1 December 2026' : '1. Dezember 2026' }}</time> · Version 1.0<br>{{ $english ? 'AI-assisted editorial analysis · Research checked on 1 December 2026' : 'KI-gestützte redaktionelle Analyse · Recherche geprüft am 1. Dezember 2026' }}</p>
    <p class="lead">{{ $article['intro'] }}</p>
    <div class="blog-summary"><p>{{ $article['summary'] }}</p></div>
    <p class="choice-note">{{ $english ? 'On small screens, scroll the table horizontally.' : 'Auf kleinen Bildschirmen lässt sich die Tabelle horizontal scrollen.' }}</p>
    <div class="blog-table-scroll" tabindex="0" role="region" aria-label="{{ $article['table_caption'] }}">
        <table class="blog-table">
            <caption>{{ $article['table_caption'] }}</caption>
            <thead><tr>@foreach($article['columns'] as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach($article['rows'] as $row)
                <tr><th scope="row">{{ $row[0] }}</th><td><strong>{{ $row[1] }}</strong></td><td>{{ $row[2] }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @foreach($article['sections'] as $section)
        <section class="article-section">
            <h2>{{ $section['title'] }}</h2>
            @foreach($section['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
        </section>
    @endforeach
    <section class="article-section" aria-labelledby="sources-heading">
        <h2 id="sources-heading">{{ $article['sources_title'] }}</h2>
        <p>{{ $article['sources_intro'] }}</p>
        <ol class="blog-sources">
            @foreach($article['sources'] as $source)
                <li>{{ $source['label'] }}<a href="{{ $source['url'] }}" rel="noopener noreferrer">{{ $source['url'] }}</a></li>
            @endforeach
        </ol>
    </section>
    <p><a href="https://xpa.htki.de/blog?lang={{ $language }}">https://xpa.htki.de/blog?lang={{ $language }}</a></p>
</article>
@endsection
