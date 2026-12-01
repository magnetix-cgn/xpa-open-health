@php($sectionTracks = config(($audioSectionConfig ?? 'section_audio').'.'.$audioSection))
@if(is_array($sectionTracks))
<details class="section-audio" data-audio-section="{{ $audioSection }}">
    <summary>{{ $english ? 'Listen to this section · German / English' : 'Diesen Abschnitt anhören · Deutsch / Englisch' }}</summary>
    <p class="choice-note">{{ $english ? 'AI-generated narration. Choose a language and press play. Each transcript contains the exact narration text.' : 'KI-generierte Sprachausgabe. Wähle eine Sprache und drücke die Wiedergabetaste. Jedes Transkript enthält den genauen Sprechertext.' }}</p>
    <div class="choice-grid">
        @foreach(['de' => 'Deutsch', 'en' => 'English'] as $trackLanguage => $trackLabel)
            @php($track = $sectionTracks[$trackLanguage])
            <div class="audio-card" lang="{{ $trackLanguage }}">
                <p id="{{ $audioSection }}-audio-{{ $trackLanguage }}">{{ $trackLabel }} · {{ $trackLanguage === 'de' ? 'KI-generiert' : 'AI-generated' }}</p>
                <audio controls preload="none" aria-labelledby="{{ $audioSection }}-audio-{{ $trackLanguage }}">
                    <source src="{{ $track['src'] }}" type="audio/mpeg">
                    {{ $trackLanguage === 'de' ? 'Dein Browser unterstützt keine Audiowiedergabe.' : 'Your browser does not support audio playback.' }}
                </audio>
                @include('partials.audio-share', ['shareSource' => $track['src'], 'shareLanguage' => $trackLanguage])
                <p>{{ $trackLanguage === 'de' ? 'Texttranskript' : 'Text transcript' }}:<br><a href="{{ request()->getSchemeAndHttpHost() }}{{ $track['transcript'] }}">{{ request()->getSchemeAndHttpHost() }}{{ $track['transcript'] }}</a></p>
            </div>
        @endforeach
    </div>
</details>
@endif
