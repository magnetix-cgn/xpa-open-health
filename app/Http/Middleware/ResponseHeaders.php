<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResponseHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $publicPath = in_array('/'.ltrim($request->path(), '/'), config('seo.public_paths'), true);
        $indexable = $publicPath && in_array($request->method(), ['GET', 'HEAD'], true)
            && $response->getStatusCode() === 200;
        $response->headers->set('X-Robots-Tag', $indexable ? 'index, follow' : 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $formAction = $request->is('newsletter') ? "'self'" : "'none'";
        $response->headers->set('Content-Security-Policy', "default-src 'self'; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'; form-action $formAction; base-uri 'none'");

        return $response;
    }
}
