<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\{
    InviteDoctorController,
    GetDoctorsController,
    ListDoctorPatientsController
};
use \App\Http\Middleware\AdminMiddleware;
use \App\Http\Middleware\DoctorMiddleware;
use App\Http\Controllers\Doctor\PatientListController;
use App\Http\Controllers\Doctor\PatientDetailsController;
use App\Http\Controllers\Doctor\ListMedicalRecordController;
use App\Http\Controllers\Doctor\ListDocumentController;
use App\Http\Controllers\Doctor\ViewDocumentController;
use  App\Http\Middleware\VerifyDocumentAccess;

Route::prefix('/doctor')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/invite', InviteDoctorController::class)->name('doctor.invite.accept');
    Route::get('/', GetDoctorsController::class);
});

Route::prefix('doctor')->middleware( DoctorMiddleware::class)->group(function () {
    Route::get('/patients', ListDoctorPatientsController::class)->name('doctor.patients');
    Route::get('patients/{patientId}', PatientDetailsController::class);
});

Route::prefix('doctor')->middleware(DoctorMiddleware::class)->group(function () {
    Route::get('patients/{patientId}/medical-record', ListMedicalRecordController::class);
    Route::get('patients/{patientId}/documents', ListDocumentController::class);
    Route::get('documents/{documentId}', ViewDocumentController::class)
        ->middleware(VerifyDocumentAccess::class);
});    