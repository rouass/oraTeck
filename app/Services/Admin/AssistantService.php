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

    public function validateInvitationToken(string $email, string $token): array
    {
        $invitation = $this->repository->findInvitation($email, $token);
    
        if ($invitation) {
            if ($invitation->status === 'pending' && $invitation->expires_at > now()->timestamp) {
                return [
                    'status'  => 'valid',
                    'message' => trans('messages.invitation_token_valid'),
                ];
            } elseif ($invitation->expires_at <= now()->timestamp) {
                return [
                    'status'  => 'expired',
                    'message' => trans('messages.invitation_token_expired'),
                ];
            }
        }
    
        return [
            'status'  => 'invalid',
            'message' => trans('messages.invitation_token_invalid'),
        ];
    }
    
    public function acceptInvitation(string $email, string $token, string $password): array
    {
        try {
            $invitation = $this->repository->findInvitation($email, $token);
    
            if (!$invitation) {
                return [
                    'success' => false,
                    'message' => trans('messages.invitation_token_invalid'),
                ];
            }
    
            if ($invitation->expires_at <= now()->timestamp) {
                return [
                    'success' => false,
                    'message' => trans('messages.invitation_token_expired'),
                ];
            }
    
            $user = User::where('email', $invitation->email)->firstOrFail();
    
            if (!Hash::check('', $user->password)) {
                throw new \Exception(trans('messages.invalid_activation'));
            }
    
            $user->update(['password' => Hash::make($password)]);
            $invitation->delete();
    
            return [
                'success' => true,
                'message' => trans('messages.account_activated_successfully'),
            ];
        } catch (\Exception $e) {
            Log::error('Invitation acceptance failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => trans('messages.invitation_acceptance_failed'),
            ];
        }
    }
}