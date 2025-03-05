<?php

namespace App\Interfaces\Authentication;

interface LogoutRepositoryInterface
{
    public function logout(): array;
}