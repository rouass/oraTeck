<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\AssistantRepositoryInterface;
use App\Models\User;
use App\Models\Assistant;
use Illuminate\Support\Facades\DB;
use App\Models\UserInvitation;
use Carbon\Carbon;

class AssistantRepository implements AssistantRepositoryInterface
{
    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId): Assistant 
    {
        $user = new User();
        $user->setFirstName($firstName)
             ->setLastName($lastName)
             ->setEmail($email)
             ->setDateOfBirth($dateOfBirth)
             ->setPhoneNumber($phoneNumber);

            $user->forceFill(['role' => 'assistant','password' => '',])->save();
        
            $assistant = new Assistant();
            $assistant->setDepartmentId($departmentId);
            $assistant->user()->associate($user);
            $assistant->save();

        $assistant->load('user');

        return $assistant;
    }

    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        $invitation = new UserInvitation();
        $invitation->setEmail($email)
                ->setToken($token)
                ->setExpiresAt(Carbon::now()->addHours($expirationHours)->timestamp)
                ->setStatus('pending')
                ->setInvitationType('assistant');
        $invitation->save();
    }

    public function findValidInvitation(string $email, string $token): ?UserInvitation
    {
        $invitation = UserInvitation::where('email', $email)
            ->where('status', 'pending')
            ->where('expires_at', '>', now()->timestamp)
            ->first();

        if ($invitation && ($invitation->token === $token))
        {
            return $invitation;
        }

        return null;
    }

    public function findExpiredInvitation(string $email, string $token): ?UserInvitation
    {
        return UserInvitation::where('email', $email)
            ->where('token', $token)
            ->where('expires_at', '<=', now()->timestamp)
            ->first();
    }
}