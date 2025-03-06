<?php

namespace App\Interfaces\Authentication;

use App\Models\User;

interface AuthenticationRepositoryInterface
{
    public function login(array $credentials): ?array;
    public function refreshToken(string $refreshToken): ?array;
    public function logout(): array;

}