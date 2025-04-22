<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvitationResendMail extends Mailable {
    use Queueable, SerializesModels;

    public $token;
    public $email;

    public function __construct(string $email)
    {
        $this->email = $email;
    }

    public function build()
    {
        return $this->subject(trans('emails.invitation.subjectResend'))
                    ->markdown('emails.invitation_resend');
    }
}