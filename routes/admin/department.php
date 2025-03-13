<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Department\{
   ListDepartmentController,
   CreateDepartmentController,
   ShowDepartmentController,
   UpdateDepartmentController,
   DestroyDepartmentController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('api/department')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/', ListDepartmentController::class);
    Route::post('/', CreateDepartmentController::class);
    Route::get('/{id}', ShowDepartmentController::class);
    Route::put('/{id}', UpdateDepartmentController::class);
    Route::delete('/{id}', DestroyDepartmentController::class);
});