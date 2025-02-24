<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController ;
use App\Http\Controllers\API\Authentication\LogoutController ;
use App\Http\Controllers\API\Authentication\PasswordController;

Route::prefix('auth')->group(function ()
{
    Route::post('/login', [AuthenticationController::class, 'login'])->name('auth.login');
    Route::post('/refresh-token', [AuthenticationController::class, 'refreshToken']);
    Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth:api');
});

Route::prefix('password')->group(function ()
{
    Route::post('/email', [PasswordController::class, 'sendResetLinkEmail']);
    Route::get('/reset/{token}', [PasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset', [PasswordController::class, 'reset']);    
});