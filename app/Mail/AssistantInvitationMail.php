<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssistantInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $token;
    public User $user;

    public function __construct(User $user)
    {
        $this->token = generateRandom(config('constants.token_length'));
        $this->user = $user;
    }

    public function build()
    {
        $url = route('assistant.invite', ['token' => $this->token, 'email' => $this->user->email]);

        return $this->subject(__('emails.invitation.subject'))
                    ->markdown('emails.assistant_invitation', [
                        'url'  => $url,
                        'name' => $this->user->first_name,
                    ]);
    }
}