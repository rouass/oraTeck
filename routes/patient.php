<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Patient\{
    GetPatientMedicalRecordAndAllergiesController,
    ListPatientsController,
    RegisterPatientController
};

use \App\Http\Middleware\AdminMiddleware;

Route::prefix('/patient')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/{patient}/medicalRecordAllergies', GetPatientMedicalRecordAndAllergiesController::class)->name('patients.show');
    Route::get('', ListPatientsController::class)->name('patients.index');
    Route::post('/create', RegisterPatientController::class);
});