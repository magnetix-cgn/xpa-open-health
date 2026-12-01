@extends('layouts.public')
@php($english = $language === 'en')
@section('content')
    <span class="badge">xPA Open Health · AI Insights</span>
    <h1>Blog</h1>
    <p class="lead">{{ $english ? 'Research, sources and context about digital patient records.' : 'Recherche, Quellen und Einordnung zur digitalen Patientenakte.' }}</p>
    <article class="blog-card">
        <p class="blog-meta"><time datetime="2026-12-01">{{ $english ? '1 December 2026' : '1. Dezember 2026' }}</time> · {{ $english ? 'Version 1.0 · AI-assisted editorial analysis' : 'Version 1.0 · KI-gestützte redaktionelle Analyse' }}</p>
        <h2>{{ $article['title'] }}</h2>
        <p>{{ $article['intro'] }}</p>
        <p><a href="https://xpa.htki.de/blog/epa-widerspruch-zahlen?lang={{ $language }}">https://xpa.htki.de/blog/epa-widerspruch-zahlen?lang={{ $language }}</a></p>
    </article>
@endsection
