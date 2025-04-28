<?php

namespace App\Interfaces;

use App\Models\Assistant;
use Illuminate\Http\UploadedFile;

interface AssistantRepositoryInterface
{
    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId,UploadedFile $cinDocument,UploadedFile $contractDocument,int $contractType): Assistant;
    public function createInvitation(string $email, string $token, int $expirationHours): void;
}
