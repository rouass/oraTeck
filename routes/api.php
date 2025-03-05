<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\LoginController;
use App\Http\Controllers\API\Authentication\RefreshTokenController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
        Route::post('/refresh-token', RefreshTokenController::class);
    });