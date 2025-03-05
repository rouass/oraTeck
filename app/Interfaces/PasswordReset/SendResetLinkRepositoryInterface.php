<?php

namespace App\Interfaces\PasswordReset;

interface SendResetLinkRepositoryInterface
{
    public function sendResetLink(array $credentials): void;
}