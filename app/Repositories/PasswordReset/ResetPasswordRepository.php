<?php

namespace App\Repositories\PasswordReset;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Interfaces\PasswordReset\ResetPasswordRepositoryInterface;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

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
            throw new InvalidCredentialsException(__($status), Response::HTTP_UNAUTHORIZED);
        }
    }


    public function sendResetLink(array $credentials): void
    {
        $status = Password::sendResetLink($credentials);

        if ($status !== Password::RESET_LINK_SENT) {
            throw new InvalidCredentialsException(trans('messages.auth.reset_link_failed'), Response::HTTP_BAD_REQUEST);
        }
    }

    public function verifyResetToken(array $credentials): bool
    {
        $user = User::where('email', $credentials['email'])->first();
        if (!$user) {
            return false;
        }
        return Password::getRepository()->exists($user, $credentials['token']);
    }
}