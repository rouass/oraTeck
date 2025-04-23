<?php

use App\Http\Controllers\PatientHospital\RegisterPatientToHospitalController;

Route::post('/patient/{patient_id}/hospitals/{hospital_id}/register', RegisterPatientToHospitalController::class);