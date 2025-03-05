<?php

namespace App\Services\PasswordReset;

use App\Repositories\PasswordReset\ResetPasswordRepository;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response; 

class ResetPasswordService
{
    public function __construct(private ResetPasswordRepository $resetPasswordRepository)
    {
    }


    public function resetPassword(array $credentials): void
    {
        try {
            $this->resetPasswordRepository->resetPassword($credentials);
        } catch (InvalidCredentialsException $e) {
            throw new InvalidCredentialsException(trans('messages.password_reset_failed'), Response::HTTP_BAD_REQUEST);
        }
    }
    }