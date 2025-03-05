<?php

namespace App\Repositories\Authentication;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Authentication\LogoutRepositoryInterface;

class LogoutRepository implements LogoutRepositoryInterface
{
    public function logout(): array
    {
        if (!auth('api')->check()) {
            throw new InvalidCredentialsException(trans('messages.auth.logout_failed'),Response::HTTP_UNAUTHORIZED);
        }

        auth('api')->user()->token()->revoke();

        return [];
    }
}