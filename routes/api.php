<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController;
use App\Http\Controllers\API\Authentication\RefreshTokenController;
use App\Http\Controllers\API\Authentication\LogoutController;
use App\Http\Controllers\API\PasswordReset\SendResetLinkController;
use App\Http\Controllers\API\PasswordReset\ShowResetFormController;
use App\Http\Controllers\API\PasswordReset\ResetPasswordController;

Route::prefix('auth')->group(function ()
{
        Route::post('/login', AuthenticationController::class)->name('login'); 
        Route::post('/refresh-token', RefreshTokenController::class);
        Route::post('/logout', LogoutController::class)->middleware('auth:api');
});

Route::prefix('password')->group(function () {
    Route::post('/send-reset-link', SendResetLinkController::class)->name('password.email');
    Route::get('/reset/{token}', ShowResetFormController::class)->name('password.reset');
    Route::post('/reset', ResetPasswordController::class)->name('password.update');
});

