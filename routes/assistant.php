<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Assistant\{
    InviteAssistantController,
    AcceptInvitationController
};
use \App\Http\Middleware\AdminMiddleware;

Route::prefix('/assistant')->middleware(AdminMiddleware::class)->group(function () {
    Route::post('/invite', InviteAssistantController::class)->name('assistant.invite.accept');
});