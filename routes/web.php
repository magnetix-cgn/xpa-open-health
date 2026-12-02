<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsletterController;

Route::get('/sitemap.xml', function () {
    return response()->view('sitemap', ['paths' => config('seo.public_paths')])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
});

Route::middleware('web')->group(function () {
    Route::get('/newsletter', [NewsletterController::class, 'show']);
    Route::post('/newsletter', [NewsletterController::class, 'store']);
});

Route::get('/', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';

    return response()->view('home', ['language' => $language]);
});

Route::get('/secondary-use', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';
    $article = config('secondary_use.'.$language);

    return response()->view('secondary-use', [
        'language' => $language,
        'article' => $article,
        'audio' => config('secondary_use_audio'),
        'pageTitle' => $article['title'].' · xPA Open Health',
        'description' => $article['intro'],
        'pagePath' => '/secondary-use',
    ]);
});

Route::get('/health', function () {
    return response()->json([
        'service' => 'xpa-open-health',
        'status' => 'ok',
        'stage' => config('xpa.stage'),
        'patient_records_available' => false,
        'release' => config('xpa.release'),
    ]);
});

Route::get('/blog', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';

    return response()->view('blog.index', [
        'language' => $language,
        'article' => config('blog.'.$language),
        'pageTitle' => 'Blog · xPA Open Health',
        'isArticle' => false,
        'description' => $language === 'en' ? 'Research and context from xPA Open Health.' : 'Recherche und Einordnung von xPA Open Health.',
        'pagePath' => '/blog',
    ]);
});

Route::get('/blog/epa-nein-danke', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';
    $article = config('guest_commentary.'.$language);

    return response()->view('blog.guest-commentary', [
        'language' => $language,
        'article' => $article,
        'pageTitle' => $article['title'].' · xPA Open Health',
        'description' => $article['intro'],
        'pagePath' => '/blog/epa-nein-danke',
    ]);
});

Route::get('/blog/epa-widerspruch-zahlen', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';
    $article = config('blog.'.$language);

    return response()->view('blog.article', [
        'language' => $language,
        'article' => $article,
        'pageTitle' => $article['title'].' · xPA Open Health',
        'description' => $article['intro'],
        'pagePath' => '/blog/epa-widerspruch-zahlen',
    ]);
});

Route::get('/about-xpa', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';
    $article = config('xpa_introduction.'.$language);

    return response()->view('about-xpa', [
        'language' => $language,
        'article' => $article,
        'audio' => config('xpa_introduction_audio'),
        'pageTitle' => $article['title'].' · xPA Open Health',
        'description' => $article['intro'],
        'pagePath' => '/about-xpa',
    ]);
});
