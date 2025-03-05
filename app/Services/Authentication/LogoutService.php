<?php

namespace App\Services\Authentication;

use App\Repositories\Authentication\LogoutRepository;
use App\Exceptions\InvalidCredentialsException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogoutService
{
    public function __construct(private LogoutRepository $logoutRepository) {}

    public function logout(): array
    {
        try {
            return $this->logoutRepository->logout();
        } catch (\Exception $e) {
            throw new InvalidCredentialsException(trans('messages.auth.logout_failed'),Response::Response::HTTP_BAD_REQUEST);
        }
    }
}