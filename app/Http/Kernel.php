<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // <<< BU YERDA BO‘LISHI SHART
    protected $middlewareGroups = [
        'web' => [
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\LoadSettings::class,
        ],

        'api' => [
            // ...
        ],
    ];
}
