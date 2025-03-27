<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\DepartmentDoctor\{
    AssignDoctorToDepartmentController,
    GetDoctorDepartmentsController,
    GetDepartmentDoctorsController
};

Route::prefix('doctor')->middleware([RoleMiddleware::class . ':' . config('constants.roles.admin') . ',' . config('constants.roles.assistant')])->group(function ()
{
    Route::post('/{doctor}/department/{departmentId}', AssignDoctorToDepartmentController::class);
    Route::get('{doctorId}/departments', GetDoctorDepartmentsController::class);
});

Route::prefix('departments')->middleware([RoleMiddleware::class . ':' . config('constants.roles.admin') . ',' . config('constants.roles.assistant')])->group(function ()
{
    Route::get('/{departmentId}/doctors', GetDepartmentDoctorsController::class);
});