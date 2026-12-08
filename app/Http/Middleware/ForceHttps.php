<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Redirige tout accès HTTP vers HTTPS (301) en production. */
class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('rapidpharma.force_https') && app()->isProduction() && ! $request->secure()) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
