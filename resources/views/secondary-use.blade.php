@extends('layouts.public')
@php($english = $language === 'en')
@section('content')
    <a href="{{ request()->getSchemeAndHttpHost() }}/{{ $english ? '?lang=en' : '?lang=de' }}">{{ request()->getSchemeAndHttpHost() }}/{{ $english ? '?lang=en' : '?lang=de' }}</a>
    <article aria-labelledby="article-heading">
        <p class="badge">{{ $english ? 'Planned · Outside Stage 1' : 'Geplant · Außerhalb der ersten Ausbaustufe' }}</p>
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
        <p class="choice-note">{{ $english ? 'Draft article' : 'Artikelentwurf' }} · v{{ config('secondary_use.version') }} · <time datetime="{{ config('secondary_use.updated') }}">{{ config('secondary_use.updated') }}</time> · xpa-open-health#8</p>
    </article>
    <section class="audio-section" aria-labelledby="audio-heading">
        <h2 id="audio-heading">{{ $english ? 'Listen in German or English' : 'Auf Deutsch oder Englisch anhören' }}</h2>
        <p>{{ $english ? 'AI-generated narration. Choose either language; playback starts only when you press play. The article text above is the transcript for the selected page language.' : 'KI-generierte Sprachausgabe. Wähle eine Sprache; die Wiedergabe startet erst mit der Wiedergabetaste. Der Artikeltext oben ist das Transkript der gewählten Seitensprache.' }}</p>
        <div class="choice-grid">
            @foreach(['de' => 'Deutsch', 'en' => 'English'] as $audioLanguage => $audioLabel)
                <figure class="audio-card" lang="{{ $audioLanguage }}">
                    <figcaption id="audio-{{ $audioLanguage }}">{{ $audioLabel }} · {{ $audioLanguage === 'de' ? 'KI-generiert' : 'AI-generated' }}</figcaption>
                    <audio controls preload="none" aria-labelledby="audio-{{ $audioLanguage }}">
                        <source src="{{ $audio[$audioLanguage]['src'] }}" type="audio/mpeg">
                        {{ $audioLanguage === 'de' ? 'Dein Browser unterstützt keine Audiowiedergabe.' : 'Your browser does not support audio playback.' }}
                    </audio>
                    <p>{{ $audioLanguage === 'de' ? 'Audio als MP3' : 'Audio as MP3' }}:<br><a href="{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['src'] }}" download>{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['src'] }}</a></p>
                    <p>{{ $audioLanguage === 'de' ? 'Vollständiges Texttranskript' : 'Full text transcript' }}:<br><a href="{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['transcript'] }}">{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['transcript'] }}</a></p>
                </figure>
            @endforeach
        </div>
    </section>
    <section class="open-project" aria-labelledby="review-heading">
        <h2 id="review-heading">{{ $english ? 'Help review the proposal' : 'Hilf beim Review des Vorschlags' }}</h2>
        <p>{{ $english ? 'Discuss the versioned RFC and suggest synthetic tests. Please keep medical records, credentials and exploitable vulnerability details out of public comments. Follow SECURITY.md to request a private reporting channel.' : 'Diskutiert das versionierte RFC und schlagt Tests mit synthetischen Daten vor. Bitte keine medizinischen Unterlagen, Zugangsdaten oder ausnutzbaren Sicherheitsdetails öffentlich kommentieren. SECURITY.md beschreibt, wie ihr einen privaten Meldekanal anfragt.' }}</p>
        @include('partials.project-links')
    </section>
    <script src="/assets/xpa-audio.js" defer></script>
@endsection
