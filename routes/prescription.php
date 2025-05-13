<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Prescription\CreatePrescriptionController;
use App\Http\Controllers\Prescription\AddMedicationToPrescriptionController;
use App\Http\Middleware\DoctorMiddleware;

Route::prefix('prescriptions')->middleware(DoctorMiddleware::class)->group(function () {
Route::post('/add-medication', AddMedicationToPrescriptionController::class);
Route::post('/', CreatePrescriptionController::class);

});