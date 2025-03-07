<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Hospital\HospitalListController;
use App\Http\Controllers\Admin\Hospital\HospitalShowController;
use App\Http\Controllers\Admin\Hospital\HospitalCreateController;
use App\Http\Controllers\Admin\Hospital\HospitalUpdateController;
use App\Http\Controllers\Admin\Hospital\HospitalDestroyController;

Route::prefix('hospital')->group(function () {
    Route::get('/', HospitalListController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); // List all hospitals
    Route::get('/{id}', HospitalShowController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); // Get a single hospital by ID
    Route::post('/', HospitalCreateController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); // Create a hospital
    Route::put('/{id}', HospitalUpdateController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); // Update a hospital
    Route::delete('/{id}', HospitalDestroyController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class); // Delete a hospital
});