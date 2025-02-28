<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController;
use App\Http\Controllers\API\Authentication\LogoutController;

Route::prefix('auth')->group(function ()
{
        Route::post('/login', AuthenticationController::class)->name('login'); 
        Route::post('/logout', LogoutController::class)->middleware(\App\Http\Middleware\AuthenticateMiddleware::class);
});