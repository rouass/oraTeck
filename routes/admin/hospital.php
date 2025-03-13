<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Hospital\ListHospitalController;
use App\Http\Controllers\Admin\Hospital\ShowHospitalController;
use App\Http\Controllers\Admin\Hospital\CreateHospitalController;
use App\Http\Controllers\Admin\Hospital\UpdateHospitalController;
use App\Http\Controllers\Admin\Hospital\DestroyHospitalController;
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('api/hospital')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/', ListHospitalController::class); 
    Route::get('/{id}', ShowHospitalController::class); 
    Route::post('/', CreateHospitalController::class);
    Route::put('/{id}', UpdateHospitalController::class); 
    Route::delete('/{id}', DestroyHospitalController::class); 
});