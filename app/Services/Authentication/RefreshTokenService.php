<?php

namespace App\Services\Authentication;

use App\Repositories\Authentication\RefreshTokenRepository;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response; 

class RefreshTokenService
{
    protected RefreshTokenRepository $refreshTokenRepo;

    public function __construct(RefreshTokenRepository $refreshTokenRepo)
    {
        $this->refreshTokenRepo = $refreshTokenRepo;
    }

    public function refreshToken(string $refreshToken): array
    {
        $response = $this->refreshTokenRepo->refreshToken($refreshToken);

        if ($response) {
            return $response;
        }

        throw new InvalidCredentialsException(trans('messages.auth.failed_to_refresh_token'), Response::HTTP_BAD_REQUEST);
    }
}
