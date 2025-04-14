<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\DepartmentDoctor\{
    AssignDoctorToDepartmentController,
    GetDoctorDepartmentsController,
    GetDepartmentDoctorsController,
    RemoveDoctorFromDepartmentController,
    RestoreDoctorToDepartmentController
};

Route::prefix('departmentDoctor')->middleware([
    RoleMiddleware::class . ':' . config('constants.roles.admin') . ',' . config('constants.roles.assistant')])->group(function () 
    {
    Route::post('/doctor/{doctor}/department/{departmentId}', AssignDoctorToDepartmentController::class);
    Route::post('/doctor/{doctorId}/departments', GetDoctorDepartmentsController::class);
    Route::delete('/doctor/{doctor}/department/{departmentId}', RemoveDoctorFromDepartmentController::class);
    Route::post('/doctor/{doctor}/department/{departmentId}/restore', RestoreDoctorToDepartmentController::class);
    Route::post('department/{departmentId}/doctors', GetDepartmentDoctorsController::class);
    });