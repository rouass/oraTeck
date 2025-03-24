<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\AssistantRepositoryInterface;
use App\Models\User;
use App\Models\Assistant;
use Illuminate\Support\Facades\DB;
use App\Models\UserInvitation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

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

            $user->forceFill(['role' => config('constants.roles.assistant'),'password' => generateRandom(config('constants.password_length')), ])->save();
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
                ->setStatus(Config::get('constants.invitation_status.pending'))
                ->setInvitationType(Config::get('constants.roles.assistant'));
        $invitation->save();
    }

}