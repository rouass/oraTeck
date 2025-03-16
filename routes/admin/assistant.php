<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Assistant\{
    InviteAssistantController,
    ValidateInvitationController,
    AcceptInvitationController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('api/assistant')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/invite', InviteAssistantController::class);
    Route::post('/invite/validate', ValidateInvitationController::class);
    Route::post('/invite/accept', AcceptInvitationController::class);
});