<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AssistantInvitationMail extends Mailable
{
    public function __construct(private string $token) {}

    public function build()
    {
        return $this->subject(__('messages.invitation_email_subject'))
                    ->view('emails.assistant_invitation')
                    ->with(['token' => $this->token]);
    }
}