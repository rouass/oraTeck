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
                $this->loadRoutesFrom(base_path('routes/assistant.php'));
                $this->loadRoutesFrom(base_path('routes/doctor.php'));
                $this->loadRoutesFrom(base_path('routes/admin/userInvitation.php'));
                $this->loadRoutesFrom(base_path('routes/departmentDoctor.php'));
                $this->loadRoutesFrom(base_path('routes/patient.php'));
                $this->loadRoutesFrom(base_path('routes/medication.php'));
                $this->loadRoutesFrom(base_path('routes/prescription.php'));
                $this->loadRoutesFrom(base_path('routes/assitantPatientManagement.php'));
                $this->loadRoutesFrom(base_path('routes/assistantPatientAppointment.php'));
                $this->loadRoutesFrom(base_path('routes/AssistantDepartment.php'));
                $this->loadRoutesFrom(base_path('routes/medicalRecordd.php'));

            });
    }
}
