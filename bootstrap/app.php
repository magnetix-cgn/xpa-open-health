<?php

use App\Http\Middleware\ResponseHeaders;
use App\Http\Middleware\CanonicalXpaHost;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(using: function (): void {
        require __DIR__.'/../routes/web.php';
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(ResponseHeaders::class);
        $middleware->prepend(CanonicalXpaHost::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    })->create();
