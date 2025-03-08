<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Block\{
    BlockListController,
    BlockCreateController,
    BlockShowController,
    BlockUpdateController,
    BlockDestroyController
};

Route::prefix('block')->group(function () {
    Route::get('/', BlockListController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
    Route::post('/', BlockCreateController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
    Route::get('/{id}', BlockShowController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
    Route::put('/{id}', BlockUpdateController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
    Route::delete('/{id}', BlockDestroyController::class)->middleware(\App\Http\Middleware\AdminMiddleware::class);
});