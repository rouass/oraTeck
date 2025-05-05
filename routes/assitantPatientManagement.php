<?php

use App\Http\Controllers\Patient\SearchPatientsController;
use App\Http\Controllers\Patient\GetPatientStatusController;
use App\Http\Controllers\Patient\RegisterPatientController;
use App\Http\Controllers\Patient\GetPatientProfileController;
use App\Http\Controllers\Patient\UpdatePatientController;
use App\Http\Controllers\PatientDepartment\RegisterPatientToDepartmentController;
use App\Http\Controllers\PatientHospital\RegisterPatientToHospitalController;
use App\Http\Controllers\Patient\GenerateAccessKeyController;
use App\Http\Controllers\Patient\ValidateAccessKeyController;
use App\Http\Controllers\DoctorPatient\AssignDoctorToPatientController;
use App\Http\Controllers\Patient\ListPatientsController;
use App\Http\Middleware\AssistantMiddleware;
use App\Http\Middleware\DepartmentRestrictionMiddleware;

Route::middleware(AssistantMiddleware::class)->prefix('patients')->group(function () {
    Route::get('/search', SearchPatientsController::class)->name('patients.search');
    Route::get('/{id}/status', GetPatientStatusController::class)->name('patients.status');
    Route::post('/', RegisterPatientController::class)->name('patients.store');
    Route::get('/{id}', GetPatientProfileController::class)->middleware(DepartmentRestrictionMiddleware::class)->name('patients.show');
    Route::put('/{id}', UpdatePatientController::class)->middleware(DepartmentRestrictionMiddleware::class)->name('patients.update');
    Route::post('/register-to-department', RegisterPatientToDepartmentController::class)->name('patients.register.department');
    Route::post('/register-to-hospital', RegisterPatientToHospitalController::class)->name('patients.register.hospital');
    Route::post('/access-key/generate', GenerateAccessKeyController::class)->middleware(DepartmentRestrictionMiddleware::class)->name('patients.access-key.generate');
    Route::post('/access-key/validate', ValidateAccessKeyController::class)->name('patients.access-key.validate');
    Route::post('/{patientId}/doctors/{doctorId}/assign', AssignDoctorToPatientController::class)->middleware(DepartmentRestrictionMiddleware::class)->name('patients.doctors.assign');
    Route::get('/', ListPatientsController::class)->name('patients.index');
});