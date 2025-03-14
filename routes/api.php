<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\RefreshTokenController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Controllers\Admin\Assistant\AssistantCreateController;

// use App\Http\Controllers\API\PasswordReset\SendResetLinkController;
// use App\Http\Controllers\API\PasswordReset\ShowResetFormController;
// use App\Http\Controllers\API\PasswordReset\ResetPasswordController;
use App\Http\Middleware\AuthenticateMiddleware ;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
        Route::post('/logout', LogoutController::class)->middleware(AuthenticateMiddleware::class);
        Route::post('/refresh-token', RefreshTokenController::class);
    });
