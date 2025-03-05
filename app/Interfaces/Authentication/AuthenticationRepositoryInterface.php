<?php

namespace App\Interfaces\Authentication;

use App\Models\User;

interface AuthenticationRepositoryInterface
{
    public function login(array $credentials): ?array;
}