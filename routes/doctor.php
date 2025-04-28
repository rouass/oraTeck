<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\{
    InviteDoctorController,
    GetDoctorsController,
    ListDoctorPatientsController,
    PatientListController,
    PatientDetailsController,
    ListMedicalRecordController,
    ListDocumentController,
    ViewDocumentController,
    StreamDocumentController,
};
use \App\Http\Middleware\AdminMiddleware;
use \App\Http\Middleware\DoctorMiddleware;
use App\Http\Middleware\VerifyDocumentAccess;
use App\Http\Middleware\VerifyDoctorPatientRelationship;

use App\Http\Controllers\Doctor\GetDoctorAppointmentsController;
use App\Http\Controllers\Document\UploadMedicalRecordDocumentController;

Route::prefix('/doctor')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/invite', InviteDoctorController::class)->name('doctor.invite.accept');
    Route::get('/', GetDoctorsController::class);
});

Route::prefix('doctor')->middleware(DoctorMiddleware::class)->group(function () {
    Route::get('/patients', ListDoctorPatientsController::class)->name('doctor.patients');
    Route::get('patients/{patientId}', PatientDetailsController::class);
});

Route::prefix('doctor')->middleware(DoctorMiddleware::class)->group(function () {
    Route::get('patients/{patientId}/medical-record', ListMedicalRecordController::class);
    Route::get('patients/{patientId}/documents', ListDocumentController::class);
    Route::get('documents/{documentId}', ViewDocumentController::class)->middleware(VerifyDocumentAccess::class);
    Route::get('documents/{documentId}/stream', StreamDocumentController::class)->middleware(VerifyDocumentAccess::class)->name('documents.stream');
    Route::get('/appointments', GetDoctorAppointmentsController::class)->name('doctor.appointments.list');
});

Route::post('/medical-records/{record_id}/documents', UploadMedicalRecordDocumentController::class)->middleware([DoctorMiddleware::class, VerifyDoctorPatientRelationship::class]);