<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\LoginController;
use App\Http\Controllers\API\PasswordReset\SendResetLinkController;
use App\Http\Controllers\API\PasswordReset\ShowResetFormController;
use App\Http\Controllers\API\PasswordReset\ResetPasswordController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class)->name('auth.login');
    });

Route::prefix('password')->group(function () {
        Route::post('/send-reset-link', SendResetLinkController::class)->name('password.email');
        Route::get('/reset/{token}', ShowResetFormController::class)->name('password.reset');
        Route::post('/reset', ResetPasswordController::class);
    });
    
