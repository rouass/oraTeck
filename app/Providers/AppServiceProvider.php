<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use App\Interfaces\BaseRepositoryInterface;
use App\Models\Hospital;
use App\Repositories\BaseRepository;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Passport::tokensExpireIn(now()->addDays(15));
        Passport::refreshTokensExpireIn(now()->addDays(30));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));
        Passport::enablePasswordGrant();
        $this->app->bind(BaseRepositoryInterface::class,
            function ($app) {
                return new BaseRepository(new Hospital());
            }
        );
    }
}