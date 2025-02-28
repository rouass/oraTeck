<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HospitalController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:api', 'admin'])->group(function () {
    Route::post('/hospital', [HospitalController::class, 'store']);
    Route::delete('hospital/{hospital}', [HospitalController::class, 'destroy']);
});