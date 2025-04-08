<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserInvitation\ListPendingInvitationsController;
use App\Http\Controllers\Admin\UserInvitation\ValidateInvitationController;
use App\Http\Controllers\Admin\UserInvitation\AcceptInvitationController;
use App\Http\Controllers\Admin\UserInvitation\ResendInvitationController;
use App\Http\Middleware\AdminMiddleware;

Route::prefix('/userInvitation')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('', ListPendingInvitationsController::class);
    Route::post('/validate', ValidateInvitationController::class);
    Route::post('/resend', ResendInvitationController::class);
    Route::post('/acceptInvitation', AcceptInvitationController::class)->name('invitation.accept');
 
});