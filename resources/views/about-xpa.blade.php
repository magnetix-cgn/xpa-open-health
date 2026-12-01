@extends('layouts.public')
@php($english = $language === 'en')
@section('content')
    <a href="{{ request()->getSchemeAndHttpHost() }}/{{ $english ? '?lang=en' : '?lang=de' }}">{{ request()->getSchemeAndHttpHost() }}/{{ $english ? '?lang=en' : '?lang=de' }}</a>
    <article aria-labelledby="article-heading">
        <p class="badge">{{ $english ? 'Patient record concept · In development' : 'Patientenakten-Konzept · In Entwicklung' }}</p>
        <div data-article-text>
            <h1 id="article-heading">{{ $article['title'] }}</h1>
            <p class="lead">{{ $article['intro'] }}</p>
            @foreach($article['sections'] as $section)
                <section class="article-section">
                    <h2>{{ $section['heading'] }}</h2>
                    <p>{{ $section['text'] }}</p>
                </section>
            @endforeach
        </div>
        <p class="choice-note">{{ $english ? 'Draft article' : 'Artikelentwurf' }} · v{{ config('xpa_introduction.version') }} · <time datetime="{{ config('xpa_introduction.updated') }}">{{ config('xpa_introduction.updated') }}</time> · xpa-open-health#8</p>
    </article>
    @include('partials.article-audio')
    <section class="open-project" aria-labelledby="review-heading">
        <h2 id="review-heading">{{ $english ? 'Explore the project and contribute' : 'Das Projekt verstehen und mitgestalten' }}</h2>
        <p>{{ $english ? 'Discuss the versioned RFC and suggest synthetic tests. Please keep medical records, credentials and exploitable vulnerability details out of public comments. Follow SECURITY.md to request a private reporting channel.' : 'Diskutiert das versionierte RFC und schlagt Tests mit synthetischen Daten vor. Bitte keine medizinischen Unterlagen, Zugangsdaten oder ausnutzbaren Sicherheitsdetails öffentlich kommentieren. SECURITY.md beschreibt, wie ihr einen privaten Meldekanal anfragt.' }}</p>
        @include('partials.project-links')
    </section>
@endsection
