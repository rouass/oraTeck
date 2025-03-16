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

             $user->forceFill([
                'role' => 'assistant',
                'password' => '',
                'created_at' => now()->timestamp,
                'updated_at' => now()->timestamp
            ])->save();
        
            $assistant = new Assistant();
            $assistant->setDepartmentId($departmentId);
            $assistant->user()->associate($user);
            $assistant->save();

        $assistant->load('user');

        return $assistant;
    }

    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        UserInvitation::query()->updateOrCreate(
            ['email' => $email],
            [
                'token' => $token,
                'expires_at' => Carbon::now()->addHours($expirationHours)->timestamp,
                'status' => 'pending',
                'invitation_type' => 'assistant',
                'created_at' =>now()->timestamp,
                'updated_at' => now()->timestamp
            ]
        );
    }

    public function findInvitation(string $email, string $token): ?UserInvitation
    {
        $invitation = UserInvitation::where('email', $email)
            ->where('status', 'pending')
            ->where('expires_at', '>', now()->timestamp)
            ->first();
            
        return $invitation;
    }

    public function acceptInvitation(string $email, string $token, string $password): void
    {
        $invitation = UserInvitation::where('email', $email)
            ->where('token', $token)
            ->firstOrFail();

        $user = User::where('email', $invitation->email)->firstOrFail();

        if (!Hash::check('', $user->password)) {
            throw new \Exception(trans('messages.invalid_activation'));
        }

        $user->update(['password' => Hash::make($password)]);
        $invitation->delete();
    }
}