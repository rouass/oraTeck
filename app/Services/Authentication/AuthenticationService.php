<?php

namespace App\Services\Authentication;

use App\Repositories\Authentication\AuthenticationRepository;
use App\Exceptions\InvalidCredentialsException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response; 

class AuthenticationService
{
    protected AuthenticationRepository $authRepository;

    public function __construct(AuthenticationRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function login(array $credentials): array
    {
        $data = $this->authRepository->login($credentials);

        if (!$data) {
            throw new InvalidCredentialsException(trans('messages.invalid_credentials'),Response::HTTP_UNAUTHORIZED);
        }

        return $data;
    }

    public function refreshToken(string $refreshToken): array
    {
        $response = $this->authRepository->refreshToken($refreshToken);

        if ($response) {
            return $response;
        }

        throw new InvalidCredentialsException(trans('messages.auth.failed_to_refresh_token'), Response::HTTP_BAD_REQUEST);
    }

    public function logout(): array
    {
        try {
            return $this->authRepository->logout()?? [];
        } catch (\Exception $e) {
            throw new InvalidCredentialsException(trans('messages.auth.logout_failed'),Response::Response::HTTP_BAD_REQUEST);
        }
    }

}