<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Block\{
   ListBlockController,
   CreateBlockController,
   ShowBlockController,
   UpdateBlockController,
   DestroyBlockController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('api/block')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/', ListBlockController::class);
    Route::post('/', CreateBlockController::class);
    Route::get('/{id}', ShowBlockController::class);
    Route::put('/{id}', UpdateBlockController::class);
    Route::delete('/{id}', DestroyBlockController::class);
});