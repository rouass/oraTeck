<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\{
    InviteDoctorController,
    GetDoctorsController,
    ListDoctorPatientsController,
    PatientDetailsController,
};
use \App\Http\Middleware\AdminMiddleware;
use \App\Http\Middleware\DoctorMiddleware;

use App\Http\Controllers\Doctor\GetDoctorAppointmentsController;
use App\Http\Controllers\Document\UploadMedicalRecordDocumentController;
use App\Http\Controllers\OCR\OCRProcessController;

Route::prefix('/doctor')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/invite', InviteDoctorController::class)->name('doctor.invite.accept');
    Route::get('/', GetDoctorsController::class);
});

Route::prefix('doctor')->middleware(DoctorMiddleware::class)->group(function () {
    Route::get('/patients', ListDoctorPatientsController::class)->name('doctor.patients');
    Route::get('patients/{patientId}', PatientDetailsController::class);
});

Route::prefix('doctor')->middleware(DoctorMiddleware::class)->group(function () {
    Route::get('/appointments', GetDoctorAppointmentsController::class)->name('doctor.appointments.list');
});
Route::post('/medical-records/{record_id}/documents', UploadMedicalRecordDocumentController::class)->middleware([DoctorMiddleware::class]);


Route::post('/ocr/process', OCRProcessController::class)->middleware([DoctorMiddleware::class]);