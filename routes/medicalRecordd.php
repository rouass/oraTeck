<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Doctor\{
    ListMedicalRecordController,
    ListDocumentController,
    ViewDocumentController,
    StreamDocumentController,
};
use App\Http\Controllers\Patient\{
    GetOwnMedicalRecordController,
    ListOwnDocumentsController,
    ViewOwnDocumentController,
    StreamOwnDocumentController,
};

use App\Http\Middleware\DoctorMiddleware;
use App\Http\Middleware\PatientMiddleware;
use App\Http\Middleware\MedicalRecordAccessMiddleware;

Route::prefix('doctor')->middleware(DoctorMiddleware::class)->group(function () {
    Route::get('patients/{patientId}/medical-record', ListMedicalRecordController::class)
        ->middleware([MedicalRecordAccessMiddleware::class . ':patient']);
    
    Route::get('patients/{patientId}/documents', ListDocumentController::class)
        ->middleware([MedicalRecordAccessMiddleware::class . ':patient']);
    
    Route::get('documents/{documentId}', ViewDocumentController::class)
        ->middleware([MedicalRecordAccessMiddleware::class . ':document']);
    
    Route::get('documents/{documentId}/stream', StreamDocumentController::class)
        ->middleware([MedicalRecordAccessMiddleware::class . ':document'])
        ->name('documents.stream');
});

Route::prefix('patient')->middleware(PatientMiddleware::class)->group(function () {
    Route::get('medical-record', GetOwnMedicalRecordController::class);
    
    Route::get('documents', ListOwnDocumentsController::class);
    
    Route::get('documents/{documentId}', ViewOwnDocumentController::class)
        ->middleware([MedicalRecordAccessMiddleware::class . ':document']);
    
    Route::get('documents/{documentId}/stream', StreamOwnDocumentController::class)
        ->middleware([MedicalRecordAccessMiddleware::class . ':document'])
        ->name('patient.documents.stream');
        
});
