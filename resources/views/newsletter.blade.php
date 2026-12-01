@extends('layouts.public')
@php($english = $language === 'en')

@section('content')
    <h1>xPA Newsletter</h1>
    <p class="lead">{{ $english ? 'Stay informed about xPA development, new articles and project milestones.' : 'Bleib über die Entwicklung von xPA, neue Artikel und Projektfortschritte informiert.' }}</p>
    <p>{{ $english ? 'Free. Confirm your email address to subscribe. Every newsletter includes an unsubscribe link.' : 'Kostenlos. Bestätige deine E-Mail-Adresse, um dich anzumelden. Jeder Newsletter enthält einen Abmeldelink.' }}</p>
    @if(session('newsletter_status'))
        <div class="notice" role="status">{{ session('newsletter_status') }}</div>
    @else
        @if($errors->any())
            <div class="notice" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form class="newsletter-form" method="post" action="/newsletter?lang={{ $language }}">
            @csrf
            <label for="newsletter-email">{{ $english ? 'Email address' : 'E-Mail-Adresse' }}</label>
            <input id="newsletter-email" name="email" type="email" autocomplete="email" maxlength="254" required @if($errors->has('email')) aria-invalid="true" @endif>
            <div class="newsletter-trap" aria-hidden="true"><label for="newsletter-website">Website</label><input id="newsletter-website" name="website" tabindex="-1" autocomplete="off"></div>
            <label class="newsletter-consent" for="newsletter-consent">
                <input id="newsletter-consent" name="privacy" type="checkbox" value="1" required>
                <span>{{ $english ? 'I want to receive the xPA newsletter by email. I have read the privacy information below. I can withdraw my consent at any time using the unsubscribe link.' : 'Ich möchte den xPA-Newsletter per E-Mail erhalten. Ich habe die folgenden Datenschutzhinweise gelesen. Meine Einwilligung kann ich jederzeit über den Abmeldelink widerrufen.' }}</span>
            </label>
            <button type="submit">{{ $english ? 'Subscribe to the newsletter' : 'Newsletter abonnieren' }}</button>
        </form>
    @endif
    <section class="architecture" id="newsletter-privacy" aria-labelledby="newsletter-privacy-heading">
        <h2 id="newsletter-privacy-heading">{{ $english ? 'Newsletter privacy information' : 'Datenschutzhinweise zum Newsletter' }}</h2>
        <p>{{ $english ? 'Picologic GmbH operates this newsletter. We process your email address and subscription status to send xPA updates after your consent and email confirmation. This is separate from patient records; please do not submit health information.' : 'Picologic GmbH betreibt diesen Newsletter. Wir verarbeiten deine E-Mail-Adresse und deinen Anmeldestatus, um dir nach deiner Einwilligung und E-Mail-Bestätigung Neuigkeiten zu xPA zu senden. Dies ist von Patientenakten getrennt; bitte übermittle keine Gesundheitsdaten.' }}</p>
        <p>{{ $english ? 'Delivery uses our central Listmonk service and the Mailjet email relay. You can unsubscribe in every newsletter. Technical session cookies are used only for this signup form and its security. Your email address is not included in website URLs or application logs.' : 'Der Versand erfolgt über unseren zentralen Listmonk-Dienst und den Mailjet-Mailversand. Du kannst dich in jedem Newsletter abmelden. Technische Sitzungscookies werden nur für dieses Anmeldeformular und dessen Sicherheit verwendet. Deine E-Mail-Adresse wird nicht in Website-URLs oder Anwendungsprotokolle aufgenommen.' }}</p>
        <p>{{ $english ? 'Privacy contact and further information:' : 'Datenschutzkontakt und weitere Informationen:' }} <a href="https://eventhacker.de/datenschutz{{ $english ? '?lang=en' : '' }}">https://eventhacker.de/datenschutz{{ $english ? '?lang=en' : '' }}</a></p>
    </section>
@endsection
