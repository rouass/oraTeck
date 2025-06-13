<?php

namespace App\Traits;

use App\Models\User;
use App\Models\UserInvitation;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait UserInvitationTrait
{
    protected function createUser(string $firstName, string $lastName, string $email, string $dateOfBirth, string $phoneNumber, string $role, UploadedFile $cinDocument, UploadedFile $contractDocument, int $contractType): User
    {
        $cinPath = $this->storeDocumentPublicly($cinDocument, 'cin');
        $contractPath = $this->storeDocumentPublicly($contractDocument, 'contracts');

        $user = new User();
        $user->setFirstName($firstName)
            ->setLastName($lastName)
            ->setEmail($email)
            ->setDateOfBirth($dateOfBirth)
            ->setPhoneNumber($phoneNumber)
            ->forceFill([
                'role' => $role,
                'password' => generateRandom(config('constants.password_length')),
                'cin_document' => $cinPath,
                'contract_document' => $contractPath,
                'contract_type' => $contractType,
            ])->save();

        return $user;
    }

    protected function storeDocumentPublicly(UploadedFile $file, string $directory): string
    {
        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
        
        $path = $file->storeAs("documents/{$directory}", $filename, 'public');
        
        return $path;
    }

    protected function createUserInvitation(string $email, string $token, int $expirationHours, string $invitationType): void
    {
        UserInvitation::create([
            'email' => $email,
            'token' => $token,
            'expires_at' => Carbon::now()->addHours($expirationHours)->timestamp,
            'status' => config('constants.invitation_status.pending'),
            'invitation_type' => $invitationType,
        ]);
    }
}