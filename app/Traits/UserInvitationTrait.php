<?php

namespace App\Traits;

use App\Models\User;
use App\Models\UserInvitation;
use Carbon\Carbon;

trait UserInvitationTrait
{
    protected function createUser(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,string $role): User
    {
        $user = new User();
        $user->setFirstName($firstName)
            ->setLastName($lastName)
            ->setEmail($email)
            ->setDateOfBirth($dateOfBirth)
            ->setPhoneNumber($phoneNumber)
            ->forceFill([
                'role' => $role,
                'password' => generateRandom(config('constants.password_length')),
            ])->save();

        return $user;
    }

    protected function createUserInvitation(string $email,string $token,int $expirationHours,string $invitationType): void
    {
        UserInvitation::create([
            'email'           => $email,
            'token'           => $token,
            'expires_at'      => Carbon::now()->addHours($expirationHours)->timestamp,
            'status'          => config('constants.invitation_status.pending'),
            'invitation_type' => $invitationType,
        ]);
    }
}