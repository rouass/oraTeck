<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Hospital\HospitalListController;
use App\Http\Controllers\Admin\Hospital\HospitalShowController;
use App\Http\Controllers\Admin\Hospital\HospitalCreateController;
use App\Http\Controllers\Admin\Hospital\HospitalUpdateController;
use App\Http\Controllers\Admin\Hospital\HospitalDestroyController;

Route::prefix('hospital')->group(function () {
    Route::get('/', HospitalListController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); 
    Route::get('/{id}', HospitalShowController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); 
    Route::post('/', HospitalCreateController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); 
    Route::put('/{id}', HospitalUpdateController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); 
    Route::delete('/{id}', HospitalDestroyController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
});