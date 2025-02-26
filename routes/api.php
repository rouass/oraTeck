<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', AuthenticationController::class)->name('auth.login');
    });
