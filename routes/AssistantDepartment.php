<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Department\{
    GetAssistantDepartmentController,
    GetDepartmentPatientsController
};
use App\Http\Middleware\AssistantMiddleware;

Route::prefix('/assistant')->middleware([AssistantMiddleware::class])->group(function () {
    Route::get('/department', GetAssistantDepartmentController::class);
});

Route::prefix('/departments')->middleware([AssistantMiddleware::class])->group(function () { 
    /*works*/
    Route::get('/assistant/patients', GetDepartmentPatientsController::class);
});