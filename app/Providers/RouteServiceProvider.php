<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(function () {
                $this->loadRoutesFrom(base_path('routes/admin/hospital.php'));
                $this->loadRoutesFrom(base_path('routes/admin/department.php'));
                $this->loadRoutesFrom(base_path('routes/admin/block.php'));
                $this->loadRoutesFrom(base_path('routes/admin/assistant.php'));
                $this->loadRoutesFrom(base_path('routes/admin/userInvitation.php'));
            });
    }
}
