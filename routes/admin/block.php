<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Block\{
   ListBlockController,
   CreateBlockController,
   ShowBlockController,
   UpdateBlockController,
   DestroyBlockController,
   ListBlockByHospitalController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('/block')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/hospital', ListBlockByHospitalController::class);
    Route::get('/', ListBlockController::class);
    Route::post('/', CreateBlockController::class);
    Route::get('/{id}', ShowBlockController::class);
    Route::put('/{id}', UpdateBlockController::class);
    Route::delete('/{id}', DestroyBlockController::class);
});