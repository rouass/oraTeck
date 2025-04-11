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
        return $this->subject("You're invited to join as a ".ucfirst($this->role))
                   ->markdown('emails.user_invitation', [
                       'url' => route($this->acceptRouteName, [
                           'token' => $this->token,
                           'email' => $this->user->email
                       ]),
                       'user' => $this->user,
                       'role' => $this->role,
                       'name' => $this->user->first_name,
                   ]);
    }
}