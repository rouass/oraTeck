<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController ;
use App\Http\Controllers\API\Authentication\LogoutController ;


Route::prefix('auth')->group(function ()
    {
        Route::post('/login', [AuthenticationController::class, 'login'])->name('auth.login');
        Route::post('/refresh-token', [AuthenticationController::class, 'refreshToken']);
        Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth:api');
    });