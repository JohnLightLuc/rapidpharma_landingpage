<?php

use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        // Proxys de confiance : voir config/trustedproxy.php
        $middleware->append(SecurityHeaders::class); // global : couvre aussi les pages d'erreur
        $middleware->web(prepend: [ForceHttps::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->create();
