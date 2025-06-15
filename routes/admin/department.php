<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Department\{
   ListDepartmentController,
   CreateDepartmentController,
   ShowDepartmentController,
   UpdateDepartmentController,
   DestroyDepartmentController,
   GetDepartmentDetailedController,
   ListDepartmentsByBlockController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('/department')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/block/{blockId}', ListDepartmentsByBlockController::class);
    Route::get('/', ListDepartmentController::class);
    Route::post('/', CreateDepartmentController::class);
    Route::get('/{id}', ShowDepartmentController::class);
    Route::put('/{id}', UpdateDepartmentController::class);
    Route::delete('/{id}', DestroyDepartmentController::class);
    Route::get('/{id}/details', GetDepartmentDetailedController::class);
});