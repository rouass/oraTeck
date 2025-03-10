<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\AuthenticateMiddleware::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ];
    
    
}