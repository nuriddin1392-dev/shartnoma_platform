<?php
// bootstrap/app.php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // CSRF himoyasidan istisno
        $middleware->validateCsrfTokens(except: [
            '/submit-contract',
            '/api/payme/verification',
        ]);

        // YANGI QO'SHILGAN QATOR:
        // Bu bizning sozlamalarimizni har bir sahifada ishlaydigan qiladi
        $middleware->web(append: [
            \App\Http\Middleware\LoadSettings::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();