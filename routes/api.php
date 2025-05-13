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
use App\Http\Controllers\Notification\GetNotificationSettingsController;
use App\Http\Controllers\Notification\UpdateNotificationSettingsController;
use App\Http\Controllers\Notification\SaveWebPushSubscriptionController;
use App\Http\Controllers\Notification\GetActiveRemindersController;
use App\Http\Controllers\Notification\ToggleReminderController;
use App\Http\Controllers\Notification\SendTestNotificationController;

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



Route::get('/notification/settings', GetNotificationSettingsController::class);
Route::put('/notification/settings', UpdateNotificationSettingsController::class);
Route::post('/notification/web-push', SaveWebPushSubscriptionController::class);
Route::get('/notification/reminders', GetActiveRemindersController::class);
Route::patch('/notification/reminders/{reminderId}/toggle', ToggleReminderController::class);
Route::post('/notification/test', SendTestNotificationController::class);

