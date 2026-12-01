<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class NewsletterController
{
    public function show(Request $request)
    {
        $language = $request->query('lang') === 'en' ? 'en' : 'de';

        return response()->view('newsletter', [
            'language' => $language,
            'pageTitle' => 'Newsletter · xPA Open Health',
            'pagePath' => '/newsletter',
            'isArticle' => false,
        ]);
    }

    public function store(Request $request)
    {
        $english = $request->query('lang') === 'en';
        $target = '/newsletter?lang='.($english ? 'en' : 'de');
        $failure = $english ? 'Signup is currently unavailable. Please try again later.'
            : 'Die Anmeldung ist derzeit nicht verfügbar. Bitte versuche es später erneut.';
        $email = $request->input('email');
        $request->merge(['email' => is_string($email) ? trim($email) : $email]);

        // Store only keyed hashes in the shared file cache, never raw addresses or IPs.
        $ipKey = 'newsletter:ip:'.hash_hmac('sha256', $request->ip() ?? '', config('app.key'));
        if (RateLimiter::tooManyAttempts($ipKey, 10)) {
            return redirect($target)->withErrors(['newsletter' => $english
                ? 'Too many attempts. Please try again in an hour.' : 'Zu viele Versuche. Bitte versuche es in einer Stunde erneut.']);
        }
        RateLimiter::hit($ipKey, 3600);

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'privacy' => ['accepted'],
            'website' => ['prohibited'],
        ], [
            'email.required' => $english ? 'Please enter your email address.' : 'Bitte gib deine E-Mail-Adresse ein.',
            'email.string' => $english ? 'Please enter a valid email address.' : 'Bitte gib eine gültige E-Mail-Adresse ein.',
            'email.email' => $english ? 'Please enter a valid email address.' : 'Bitte gib eine gültige E-Mail-Adresse ein.',
            'email.max' => $english ? 'The email address is too long.' : 'Die E-Mail-Adresse ist zu lang.',
            'privacy.accepted' => $english ? 'Please consent to receiving the newsletter.' : 'Bitte stimme dem Empfang des Newsletters zu.',
            'website.prohibited' => $english ? 'Please reload the page and try again.' : 'Bitte lade die Seite neu und versuche es erneut.',
        ]);
        if ($validator->fails()) {
            return redirect($target)->withErrors($validator);
        }

        $email = mb_strtolower($validator->validated()['email']);
        $emailKey = 'newsletter:email:'.hash_hmac('sha256', $email, config('app.key'));
        if (RateLimiter::tooManyAttempts($emailKey, 3)) {
            return redirect($target)->withErrors(['newsletter' => $english
                ? 'Please check your inbox before trying again in an hour.' : 'Bitte prüfe dein Postfach, bevor du es in einer Stunde erneut versuchst.']);
        }
        RateLimiter::hit($emailKey, 3600);

        try {
            // Never retry: a timeout can occur after a confirmation was already sent.
            $response = Http::connectTimeout(3)->timeout(15)->acceptJson()->post(config('newsletter.endpoint'), [
                'email' => $email,
                'name' => '',
                'list_uuids' => [config('newsletter.list_uuid')],
            ]);
            if (!$response->successful() || !is_bool($response->json('data.has_optin'))) {
                throw new \RuntimeException('Newsletter subscription rejected.');
            }
        } catch (\Throwable $error) {
            Log::warning('xPA newsletter signup failed.', ['exception' => $error::class]);

            return redirect($target)->withErrors(['newsletter' => $failure]);
        }

        return redirect($target)->with('newsletter_status', $english
            ? 'Please check your inbox and spam folder. A new subscription becomes active only after email confirmation. If you already subscribe, no new confirmation may be sent.'
            : 'Bitte prüfe dein Postfach und den Spam-Ordner. Eine neue Anmeldung wird erst nach der E-Mail-Bestätigung aktiv. Falls du bereits angemeldet bist, wird möglicherweise keine neue Bestätigung versendet.');
    }
}
