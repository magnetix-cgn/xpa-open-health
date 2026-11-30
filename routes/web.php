<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $language = $request->query('lang') === 'en' ? 'en' : 'de';

    return response()->view('home', ['language' => $language]);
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
