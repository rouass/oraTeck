<?php

namespace App\Interfaces\Authentication;

use App\Models\User;

interface RefreshTokenRepositoryInterface
{
    public function refreshToken(string $refreshToken): ?array;
}
