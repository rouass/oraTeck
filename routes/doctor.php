<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\{
    InviteDoctorController,
    GetDoctorsController,
    ListDoctorPatientsController
};
use \App\Http\Middleware\AdminMiddleware;
use \App\Http\Middleware\DoctorMiddleware;

Route::prefix('/doctor')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/invite', InviteDoctorController::class)->name('doctor.invite.accept');
    Route::get('/', GetDoctorsController::class);
});

Route::prefix('doctor')->middleware( DoctorMiddleware::class)->group(function () {
    Route::get('/patients', ListDoctorPatientsController::class)->name('doctor.patients');
});