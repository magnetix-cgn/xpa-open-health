<?php

return [
    'name' => env('APP_NAME', 'XPA Open Health'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'https://xpa.htki.de'),
    'timezone' => 'Europe/Berlin',
    'locale' => env('APP_LOCALE', 'de'),
    'fallback_locale' => 'en',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [],
    'maintenance' => ['driver' => 'file'],
];
