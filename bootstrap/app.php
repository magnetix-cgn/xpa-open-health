<?php

use App\Http\Middleware\ResponseHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(using: function (): void {
        require __DIR__.'/../routes/web.php';
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(ResponseHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    })->create();
