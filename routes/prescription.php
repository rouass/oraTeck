<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Prescription\CreatePrescriptionController;
use App\Http\Controllers\Prescription\PrescriptionController;

use App\Http\Controllers\Prescription\AddMedicationToPrescriptionController;
use App\Http\Middleware\DoctorMiddleware;

Route::prefix('prescriptions')->middleware(DoctorMiddleware::class)->group(function () {
    Route::post('/add-medication', AddMedicationToPrescriptionController::class);
    Route::post('/', CreatePrescriptionController::class);
    Route::post('/{id}/sign', [PrescriptionController::class, 'sign']);
    Route::post('/{id}/send-email', [PrescriptionController::class, 'sendEmail']);
});

Route::get('/verify-prescription/{code}', [PrescriptionController::class, 'verify']);