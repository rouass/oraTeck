<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\LoginController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
    });