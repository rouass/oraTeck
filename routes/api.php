<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthenticationController;
use App\Http\Controllers\API\PasswordController;


Route::prefix('auth')->group(function ()
    {
        Route::post('/login', [AuthenticationController::class, 'login'])->name('auth.login');
        Route::post('/refresh-token', [AuthenticationController::class, 'refreshToken']);
        Route::post('/logout', [AuthenticationController::class, 'logout'])->middleware('auth:api');

    });
Route::post('/password/email', [PasswordController::class, 'sendResetLinkEmail']);
Route::get('password/reset/{token}', [PasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [PasswordController::class, 'reset']);    
