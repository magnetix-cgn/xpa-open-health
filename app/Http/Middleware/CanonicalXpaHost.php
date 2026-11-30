<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalXpaHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->getHost() === 'xpa.eventhacker.de') {
            return redirect()->away('https://xpa.htki.de'.$request->getRequestUri(), 308);
        }

        return $next($request);
    }
}
