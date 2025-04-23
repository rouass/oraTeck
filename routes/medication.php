<?php

use App\Http\Controllers\Medication\FindMedicationByNameController;
use App\Http\Controllers\Medication\SearchMedicationController;


Route::get('/medication/find', FindMedicationByNameController::class);
Route::get('/medication/search', SearchMedicationController::class);