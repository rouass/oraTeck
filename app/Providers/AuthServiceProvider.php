<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Gate;
use App\Interfaces\Authentication\RefreshTokenRepositoryInterface;
use App\Repositories\Authentication\RefreshTokenRepository;

class AuthServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $this->registerPolicies();
        Passport::routes();

        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
        });
    }
}    
