<?php

namespace App\Services;

use App\Interfaces\AssistantRepositoryInterface;
use App\Mail\UserInvitationMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AssistantService
{
    public function __construct(private AssistantRepositoryInterface $repository)
    {}

    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId) {
        try {
            DB::beginTransaction();

            $assistant = $this->repository->createAssistant($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,$departmentId);

            $token = generateRandom(config('constants.token_length'));
            
            $this->repository->createInvitation($assistant->user->email,$token,config('constants.expiration_invitation'));

            Mail::to($assistant->user->email)->send(
                new UserInvitationMail(
                    user: $assistant->user,
                    token: $token,
                    role: 'assistant',
                    acceptRouteName: 'assistant.invite.accept'
                )
            );

            DB::commit();
            
            return $assistant;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }
}