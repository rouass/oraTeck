<?php

namespace App\Interfaces\Admin;

use App\Models\Assistant;
use App\Models\UserInvitation;

interface AssistantRepositoryInterface
{
    public function createAssistant(string $firstName,string $LastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId): Assistant;
    public function createInvitation(string $email, string $token, int $expirationHours): void;
    public function findValidInvitation(string $email, string $token): ?UserInvitation;
}