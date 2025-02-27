<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Authentication\AuthenticationController;
use App\Http\Controllers\Admin\HospitalController;
use \App\Http\Middleware\AdminMiddleware ; 

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', AuthenticationController::class)->name('auth.login');
    });

    Route::middleware([ \App\Http\Middleware\AuthenticateMiddleware::class, \App\Http\Middleware\AdminMiddleware::class])->group(function () {
        Route::post('/hospital', [HospitalController::class, 'store'])->name('hospital.store');
        Route::delete('/hospital/{hospital}', [HospitalController::class, 'destroy'])->name('hospital.destroy');
    });