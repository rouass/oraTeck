<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController;
use App\Http\Controllers\Admin\Hospital\AddHospitalController;
use App\Http\Controllers\Admin\Hospital\DeleteHospitalController;

use \App\Http\Middleware\AdminMiddleware ; 

Route::prefix('auth')->group(function ()
    {
    Route::post('/login', AuthenticationController::class)->name('auth.login');
    });

Route::prefix('hospital')->group(function()
    {
    Route::post('/', AddHospitalController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
    Route::delete('/{hospital}', DeleteHospitalController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
    });