<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Patient\{
    GetPatientMedicalRecordAndAllergiesController,
    ListPatientsController,
    ShowPatientGeneralInfoController,
    GenerateAccessKeyController,
    ValidateAccessKeyController
};
use App\Http\Controllers\PatientDepartment\RegisterPatientToDepartmentController;
use App\Http\Controllers\DoctorPatient\AssignDoctorToPatientController;
use App\Http\Controllers\ConsentRequest\TransferRecordsController;
use App\Http\Controllers\Patient\ShowPatientHospitalRegistrationsController;

use App\Http\Middleware\AssistantMiddleware;

Route::prefix('/patient')->middleware(AssistantMiddleware::class)->group(function () {
    // Route::get('/{patient}/medicalRecordAllergies', GetPatientMedicalRecordAndAllergiesController::class)->name('patients.show');
    // Route::get('', ListPatientsController::class)->name('patients.index');
    // Route::post('/{patient_id}/department/{department_id}/register', RegisterPatientToDepartmentController::class);
    // Route::get('/{patientId}/hospitalRegistrations', ShowPatientHospitalRegistrationsController::class)->name('patients.registrations');
    // Route::post('/access-key/generate', GenerateAccessKeyController::class);
    // Route::post('/access-key/validate', ValidateAccessKeyController::class);
    // Route::post('{patient_id}/doctors/{doctor_id}/assign', AssignDoctorToPatientController::class)->name('api.patients.doctors.assign');
    // Route::post('/{patient_id}/transfer-records', TransferRecordsController::class);
});