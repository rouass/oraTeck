<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthenticationController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', [AuthenticationController::class, 'login'])->name('auth.login');
        Route::post('/refresh-token', [AuthenticationController::class, 'refreshToken']);
        Route::post('/logout', [AuthenticationController::class, 'logout'])->middleware('auth:api');


    });
