<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $token,
        public string $role,
        public string $acceptRouteName
    ) {}

    public function build()
    {
        $subjectKey = match($this->role) {
            'doctor' => 'emails.invitation.doctor_subject',
            'assistant' => 'emails.invitation.assistant_subject', 
            'patient' => 'emails.invitation.patient_subject',
            default => 'emails.invitation.default_subject'
        };

        return $this->subject(__($subjectKey))
                   ->markdown('emails.user_invitation', [
                        'url' => config('app.frontend_url') . "/accept-invitation?token=" . $this->token . "&email=" . $this->user->email . "&role=" . $this->role,
                        'user' => $this->user,
                        'role' => $this->role,
                        'name' => $this->user->first_name,
                   ]);
    }
}