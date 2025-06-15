<?php

use App\Http\Controllers\Appointment\CreateAppointmentController;
use App\Http\Controllers\Appointment\GetAppointmentDetailsController;
use App\Http\Middleware\AssistantMiddleware;
use App\Http\Middleware\DepartmentRestrictionMiddleware;
use App\Http\Controllers\Appointment\GetDoctorAvailableSlotsController;
use App\Http\Controllers\Doctor\GetDoctorAppointmentsController;
use App\Http\Controllers\Appointment\PatientAppointmentsController;

use App\Http\Middleware\PatientMiddleware;
use App\Http\Middleware\DoctorMiddleware;
 
Route::middleware(AssistantMiddleware::class)->prefix('appointments')->group(function () {
    Route::post('/', CreateAppointmentController::class)->middleware(DepartmentRestrictionMiddleware::class)->name('appointments.store');
    Route::get('/{id}', GetAppointmentDetailsController::class)->name('appointments.show');
    Route::get('doctors/{id}/available-slots', GetDoctorAvailableSlotsController::class)->name('doctors.available-slots');
});
 
Route::middleware(DoctorMiddleware::class)->prefix('doctor')->group(function () {
    Route::get('/appointments', GetDoctorAppointmentsController::class)->name('doctor.appointments.index');
});

 
Route::middleware(PatientMiddleware::class)->prefix('patient')->group(function () {
    Route::get('/appointments',PatientAppointmentsController::class)->name('patient.appointments.index');
});
