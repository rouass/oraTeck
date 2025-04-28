<?php

namespace App\Services;

use App\Interfaces\AssistantRepositoryInterface;
use App\Models\Assistant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserInvitationMail;

class AssistantService
{
    public function __construct(private AssistantRepositoryInterface $repository) {}
    public function createAssistant(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,int $departmentId, UploadedFile $cinDocument, UploadedFile $contractDocument, int  $contractType): Assistant
    {
        DB::beginTransaction();
        try {
            $assistant = $this->repository->createAssistant($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,$departmentId,$cinDocument,$contractDocument,$contractType);

            $token = generateRandom(config('constants.token_length'));

            $this->repository->createInvitation($assistant->user->email, $token, config('constants.expiration_invitation') );

            Mail::to($assistant->user->email)
                ->send(new UserInvitationMail(
                    user: $assistant->user,
                    token: $token,
                    role: config('constants.roles.assistant'),
                    acceptRouteName: 'assistant.invite.accept'
                ));

            DB::commit();
            return $assistant;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
