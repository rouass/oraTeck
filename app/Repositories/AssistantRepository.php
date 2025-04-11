<?php

namespace App\Repositories;

use App\Interfaces\AssistantRepositoryInterface;
use App\Models\Assistant;
use App\Traits\UserInvitationTrait;

class AssistantRepository implements AssistantRepositoryInterface
{
    use UserInvitationTrait;

    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId): Assistant {
        $user = $this->createUser($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,config('constants.roles.assistant'));

        $assistant = new Assistant();
        $assistant->setDepartmentId($departmentId);
        $assistant->user()->associate($user);
        $assistant->save();
        $assistant->load('user');

        return $assistant;
    }

    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        $this->createUserInvitation($email,$token,$expirationHours,config('constants.roles.assistant'));
    }
}