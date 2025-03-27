<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\DepartmentDoctor\{
    AssignDoctorToDepartmentController
};

Route::prefix('doctor')->middleware(AdminMiddleware::class)->group(function (){
    Route::post('/{doctor}/department/{departmentId}', AssignDoctorToDepartmentController::class);
});