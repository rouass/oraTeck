<?php

namespace App\Repositories\PasswordReset;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Interfaces\PasswordReset\ResetPasswordRepositoryInterface;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response; 

class ResetPasswordRepository implements ResetPasswordRepositoryInterface
{
    public function resetPassword(array $credentials): void
    {
        $status = Password::reset(
            $credentials,
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw new InvalidCredentialsException(trans($status),Response::HTTP_UNAUTHORIZED);
        }
    }
}