<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\PatientMiddleware;
use App\Http\Controllers\PatientProfile\GetPatientProfileController;
use App\Http\Controllers\PatientProfile\UpdatePatientProfileController;

Route::prefix('patient')->middleware(PatientMiddleware)->group(function ()
{
    Route::get('/profile', GetPatientProfileController::class);
    Route::put('/profile', UpdatePatientProfileController::class);
});
