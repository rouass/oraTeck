<?php

use Laravel\Passport\Passport;

public function boot()
{
    $this->registerPolicies();

    // Register Passport routes
    Passport::routes();

    // Optional: Set token expiration times
    Passport::tokensExpireIn(now()->addDays(15)); // Access token expiration
    Passport::refreshTokensExpireIn(now()->addDays(30)); // Refresh token expiration
}
