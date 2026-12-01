@php
    $shareUrl = 'https://xpa.htki.de'.$shareSource;
    $shareText = rawurlencode(($pageTitle ?? 'xPA Open Health').' · '.($shareLanguage === 'de' ? 'Deutsch' : 'English')."\n".$shareUrl);
@endphp
<p class="audio-share">
    <a class="whatsapp-share" href="https://web.whatsapp.com/send?text={{ $shareText }}" data-whatsapp-app="whatsapp://send?text={{ $shareText }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $shareLanguage === 'de' ? 'Deutsches Audio über WhatsApp teilen' : 'Share English audio via WhatsApp' }}">
        {{ $shareLanguage === 'de' ? 'Über WhatsApp teilen' : 'Share via WhatsApp' }}
    </a>
</p>
