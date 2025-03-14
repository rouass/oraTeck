<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AssistantRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Mail\AssistantInvitationMail;
use Illuminate\Support\Facades\Mail;

class AssistantService
{
    protected AssistantRepositoryInterface $repository;
    protected int $invitationExpirationHours = 24;

    public function __construct(AssistantRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId) 
    {
        try {
            $assistant = $this->repository->createAssistant($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,$departmentId);
            
            $token = Str::random(60);
            $this->repository->createInvitation($assistant->user->email, $token, $this->invitationExpirationHours);

            Mail::to($assistant->user->email)
                ->send(new AssistantInvitationMail($token, $assistant->user));

            return $assistant;
        } catch (\Exception $e) {
            Log::error('Assistant creation failed: ' . $e->getMessage());
            throw new \Exception(trans('messages.error_occurred'));
        }
    }
}