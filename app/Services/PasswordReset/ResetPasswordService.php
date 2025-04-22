<?php

namespace App\Services\PasswordReset;

use App\Repositories\PasswordReset\ResetPasswordRepository;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response; 
use Illuminate\Support\Facades\Log;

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
    
    public function sendLink(array $credentials): void
    {
        try {
            $this->resetPasswordRepository->sendResetLink($credentials);
        } catch (InvalidCredentialsException $e) {
            throw new InvalidCredentialsException($e->getMessage(), Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            throw new InvalidCredentialsException(trans('messages.auth.reset_link_failed'), Response::HTTP_BAD_REQUEST);
        }
    }
}