<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\PasswordReset\SendResetLinkController;
use App\Http\Controllers\PasswordReset\ShowResetFormController;
use App\Http\Controllers\PasswordReset\ResetPasswordController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
    });


Route::prefix('password')->group(function () {
        Route::post('/send-reset-link', SendResetLinkController::class)->name('password.email');
        Route::get('/reset/{token}', ShowResetFormController::class)->name('password.reset');
        Route::post('/reset', ResetPasswordController::class);
    });