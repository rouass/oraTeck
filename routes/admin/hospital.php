<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Hospital\HospitalListController;
use App\Http\Controllers\Admin\Hospital\HospitalShowController;
use App\Http\Controllers\Admin\Hospital\HospitalCreateController;
use App\Http\Controllers\Admin\Hospital\HospitalUpdateController;
use App\Http\Controllers\Admin\Hospital\HospitalDestroyController;
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('hospital')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/', HospitalListController::class); 
    Route::get('/{id}', HospitalShowController::class); 
    Route::post('/', HospitalCreateController::class);
    Route::put('/{id}', HospitalUpdateController::class); 
    Route::delete('/{id}', HospitalDestroyController::class); 
});
