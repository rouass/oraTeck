<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Prescription\CreatePrescriptionController;
use App\Http\Controllers\Prescription\AddMedicationToPrescriptionController;

Route::post('/prescriptions/add-medication', AddMedicationToPrescriptionController::class);
Route::post('/prescriptions', CreatePrescriptionController::class);