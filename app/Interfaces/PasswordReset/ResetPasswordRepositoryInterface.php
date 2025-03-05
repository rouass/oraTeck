<?php

namespace App\Interfaces\PasswordReset;

interface ResetPasswordRepositoryInterface
{
    public function resetPassword(array $credentials): void;
}