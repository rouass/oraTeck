<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\DepartmentDoctor\{
    AssignDoctorToDepartmentController,
    GetDoctorDepartmentsController,
    RemoveDoctorFromDepartmentController,
    RestoreDoctorToDepartmentController,
    GetDepartmentDoctorsController,
    CheckDoctorScheduleConflictsController
};
use App\Http\Middleware\AssistantMiddleware;
use App\Http\Middleware\AdminMiddleware;

Route::prefix('departmentDoctor')->middleware([AdminMiddleware::class])
->group(function () {
    Route::post('/doctor/{doctor}/department/{departmentId}', AssignDoctorToDepartmentController::class);
    Route::post('/doctor/{doctorId}/departments', GetDoctorDepartmentsController::class);
    Route::delete('/doctor/{doctor}/department/{departmentId}', RemoveDoctorFromDepartmentController::class);
    Route::post('/doctor/{doctor}/department/{departmentId}/restore', RestoreDoctorToDepartmentController::class);
    Route::post('department/doctors', GetDepartmentDoctorsController::class);
});

Route::prefix('/departments/doctors')->middleware([AssistantMiddleware::class])
    ->group(function () {
        Route::get('', GetDepartmentDoctorsController::class);
    });
Route::post('/doctor/{doctorId}/check-schedule-conflicts', CheckDoctorScheduleConflictsController::class)->middleware([AdminMiddleware::class]);