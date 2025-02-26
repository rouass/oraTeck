<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController;
use App\Http\Controllers\API\Authentication\RefreshTokenController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', AuthenticationController::class); 
        Route::post('/refresh-token', RefreshTokenController::class);
    });
