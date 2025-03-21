<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AssistantRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Mail\AssistantInvitationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class AssistantService
{
    protected AssistantRepositoryInterface $repository;

    public function __construct(AssistantRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId) 
    {
        try {
            DB::beginTransaction();

            $assistant = $this->repository->createAssistant($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,$departmentId);
            
            $token = Str::random(60);
            $this->repository->createInvitation($assistant->getUserEmail(), $token, config('constants.expiration_invitation'));

            Mail::to( $assistant->getUserEmail())
                ->send(new AssistantInvitationMail($token, $assistant->user));
            
            DB::commit();
            return $assistant;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Assistant creation failed: ' . $e->getMessage());
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function validateInvitationToken(string $email, string $token): array
    {
        $validInvitation = $this->repository->findValidInvitation($email, $token);
        if ($validInvitation) {
            return [
                'status' => 'valid',
                'email' => $email,
                'message' => 'Token is valid'
            ];
        }
    
        $expiredInvitation = $this->repository->findExpiredInvitation($email, $token);
        if ($expiredInvitation) {
            return ['status' => 'expired', 'message' => 'Token has expired'];
        }
    
        return ['status' => 'invalid', 'message' => 'Invalid invitation token'];
    }
}