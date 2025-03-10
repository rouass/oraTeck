<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\RefreshTokenController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Middleware\AuthenticateMiddleware ;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
        Route::post('/logout', LogoutController::class)->middleware(AuthenticateMiddleware::class);
        Route::post('/refresh-token', RefreshTokenController::class);
    });
    require __DIR__ . '/admin/hospital.php';