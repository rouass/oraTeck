<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Assistant\InviteAssistantController;
use App\Http\Controllers\Admin\Assistant\{
    ListAssistantsController,
    UpdateAssistantController,
    DeleteAssistantController,
    AssistantDocumentDownloadController
};

Route::prefix('/assistant')->middleware(AdminMiddleware::class)->group(function () {
         Route::post('/invite', InviteAssistantController::class)->name('assistant.invite');
         Route::get('/list', ListAssistantsController::class)->name('assistant.list');
         Route::match(['PUT', 'POST'], '/{id}', UpdateAssistantController::class)->name('assistant.update');
         Route::delete('/{id}', DeleteAssistantController::class)->name('assistant.delete');
         Route::get('/{id}/document/{type}', AssistantDocumentDownloadController::class)->name('assistant.document.download');
     });
