    <section class="audio-section" aria-labelledby="{{ $audioHeadingId ?? 'audio-heading' }}">
        <h2 id="{{ $audioHeadingId ?? 'audio-heading' }}">{{ $english ? 'Listen in German or English' : 'Auf Deutsch oder Englisch anhören' }}</h2>
        <p>{{ $audioDescription ?? ($english ? 'AI-generated reading of the complete article. Choose a language and press play. The text transcripts contain the exact narration.' : 'KI-generierte Lesung des vollständigen Artikels. Wähle eine Sprache und drücke die Wiedergabetaste. Die Texttranskripte enthalten den genauen Sprechertext.') }}</p>
        <div class="choice-grid">
            @foreach(['de' => 'Deutsch', 'en' => 'English'] as $audioLanguage => $audioLabel)
                <figure class="audio-card" lang="{{ $audioLanguage }}">
                    <figcaption id="{{ $audioPrefix ?? 'audio' }}-{{ $audioLanguage }}">{{ $audioLabel }} · {{ $audioLanguage === 'de' ? 'KI-generiert' : 'AI-generated' }} · {{ gmdate('i:s', (int) round($audio[$audioLanguage]['duration'])) }}</figcaption>
                    <audio controls preload="none" aria-labelledby="{{ $audioPrefix ?? 'audio' }}-{{ $audioLanguage }}">
                        <source src="{{ $audio[$audioLanguage]['src'] }}" type="audio/mpeg">
                        {{ $audioLanguage === 'de' ? 'Dein Browser unterstützt keine Audiowiedergabe.' : 'Your browser does not support audio playback.' }}
                    </audio>
                    @include('partials.audio-share', ['shareSource' => $audio[$audioLanguage]['src'], 'shareLanguage' => $audioLanguage])
                    <p>{{ $audioLanguage === 'de' ? 'Audio als MP3' : 'Audio as MP3' }}:<br><a href="{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['src'] }}" download>{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['src'] }}</a></p>
                    <p>{{ $audioLanguage === 'de' ? 'Vollständiges Texttranskript' : 'Full text transcript' }}:<br><a href="{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['transcript'] }}">{{ request()->getSchemeAndHttpHost() }}{{ $audio[$audioLanguage]['transcript'] }}</a></p>
                </figure>
            @endforeach
        </div>
    </section>
