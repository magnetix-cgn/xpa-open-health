<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
