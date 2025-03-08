<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\LoginController;

Route::prefix('auth')->group(function ()
    {
        Route::post('/login', LoginController::class);
    });

require __DIR__ . '/admin/hospital.php';
require __DIR__ . '/admin/block.php';