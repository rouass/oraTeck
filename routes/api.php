<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\RefreshTokenController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Middleware\AuthenticateMiddleware ;
use App\Http\Controllers\PasswordReset\SendResetLinkController;
use App\Http\Controllers\PasswordReset\ShowResetFormController;
use App\Http\Controllers\PasswordReset\ResetPasswordController;
use App\Http\Controllers\Allergy\CheckAllergyController;
use App\Http\Controllers\Medication\GetMedicationDosageController;
use App\Http\Controllers\Notification\GetActiveRemindersController;
use App\Http\Controllers\NLPController;
use App\Http\Controllers\Document\UploadMedicalRecordDocumentController;
use App\Http\Middleware\DoctorMiddleware;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class)->name('login');;
        Route::post('/logout', LogoutController::class)->middleware(AuthenticateMiddleware::class);
        Route::post('/refresh-token', RefreshTokenController::class);
    });
    Route::prefix('password')->group(function () {
        Route::post('/send-reset-link', SendResetLinkController::class);
        Route::get('/reset', ShowResetFormController::class)->name('password.reset');
        Route::post('/reset', ResetPasswordController::class);
    });    

    Route::post('/allergy-check', CheckAllergyController::class);
    Route::get('/medications/{id}/dosage-options', GetMedicationDosageController::class);

Route::get('/notification/reminders', GetActiveRemindersController::class);
Route::post('/medical-records/{medicalRecordId}/documents', UploadMedicalRecordDocumentController::class)->middleware([DoctorMiddleware::class]);
