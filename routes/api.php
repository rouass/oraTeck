<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\LoginController;
use App\Http\Controllers\API\Authentication\LogoutController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
        Route::post('/logout', LogoutController::class)->middleware(\App\Http\Middleware\AuthenticateMiddleware::class);

    });
