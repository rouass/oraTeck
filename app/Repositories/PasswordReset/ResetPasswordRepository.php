<?php
namespace App\Repositories\PasswordReset;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class ResetPasswordRepository
{
    public function resetPassword(array $credentials): array
    {
        $status = Password::reset(
            $credentials,
            function ($user) use ($credentials) {
                $user->password = Hash::make($credentials['password']);
                $user->save();
            }
        );

        if ($status != Password::PASSWORD_RESET) {
            return [
                'success' => false,
                'statusCode' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'message' => trans($status),
            ];
        }

        return [
            'success' => true,
            'statusCode' => Response::HTTP_OK,
            'message' => trans('messages.password_reset_success'),
        ];
    }
}
