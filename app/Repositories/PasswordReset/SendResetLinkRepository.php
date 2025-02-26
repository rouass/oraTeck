<?php

namespace App\Repositories\PasswordReset;

use Illuminate\Support\Facades\Password;
use Symfony\Component\HttpFoundation\Response;

class SendResetLinkRepository
{
    public function sendResetLink(array $credentials): array
    {
        $status = Password::sendResetLink($credentials);

        if ($status == Password::RESET_LINK_SENT) {
            return [
                'success' => true,
                'statusCode' => Response::HTTP_OK,
                'message' => trans('messages.reset_link_sent'),
            ];
        } else {
            return [
                'success' => false,
                'statusCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
                'message' => trans($status),
            ];
        }
    }
}