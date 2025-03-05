<?php

namespace App\Repositories\PasswordReset;

use Illuminate\Support\Facades\Password;
use App\Interfaces\PasswordReset\SendResetLinkRepositoryInterface;
use Symfony\Component\HttpFoundation\Response;

class SendResetLinkRepository implements SendResetLinkRepositoryInterface
{
    public function sendResetLink(array $credentials): void
    {
        $status = Password::sendResetLink($credentials);

        if ($status !== Password::RESET_LINK_SENT) {
            throw new InvalidCredentialsException(trans(messages.auth.reset_link_failed),Response::HTTP_BAD_REQUEST);
        }
    }
}