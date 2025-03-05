<?php

namespace App\Services\PasswordReset;

use App\Repositories\PasswordReset\SendResetLinkRepository;
use App\Exceptions\InvalidCredentialsException;

class SendResetLinkService
{
    public function __construct(
        private SendResetLinkRepository $repository
    ) {}

    public function sendLink(array $credentials): void
    {
        try {
            $this->repository->sendResetLink($credentials);
        } catch (InvalidCredentialsException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InvalidCredentialsException(trans('messages.reset_link_failed'),Response::HTTP_BAD_REQUEST);
        }
    }
}