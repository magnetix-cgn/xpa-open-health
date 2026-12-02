@php
    $articleShareUrl = 'https://xpa.htki.de'.$articleSharePath.'?lang='.$language;
    $articleShareText = rawurlencode($articleShareTitle."\n".$articleShareUrl);
@endphp
<p class="article-share">
    <a class="whatsapp-share" href="https://web.whatsapp.com/send?text={{ $articleShareText }}" data-whatsapp-app="whatsapp://send?text={{ $articleShareText }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ($language === 'en' ? 'Share article via WhatsApp: ' : 'Artikel über WhatsApp teilen: ').$articleShareTitle }}">
        {{ $language === 'en' ? 'Share article via WhatsApp' : 'Artikel über WhatsApp teilen' }}
    </a>
</p>
