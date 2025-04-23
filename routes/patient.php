<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Patient\{
    GetPatientController,
    ListPatientsController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('/patient')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/{patient}', GetPatientController::class)->name('patients.show');
    Route::get('', ListPatientsController::class)->name('patients.index');
});