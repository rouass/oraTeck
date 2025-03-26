<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserInvitation\ListPendingInvitationsController;
use App\Http\Middleware\AdminMiddleware;

Route::prefix('/userInvitation')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/invite', ListPendingInvitationsController::class);
});