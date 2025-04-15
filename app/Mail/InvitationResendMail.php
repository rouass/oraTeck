<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvitationResendMail extends Mailable {
    use Queueable, SerializesModels;

    public $token;
    public $email;

    public function __construct(string $token, string $email)
    {
        $this->token = $token;
        $this->email = $email;
    }

    public function build()
    {
        $content = [
            'subject'           => trans('emails.invitation.subjectResend'),
            'body'              => trans('emails.invitation.body'),
            'button_url'        => config('app.frontend_url') . "/accept-invitation?token=" . $this->token . "&email=" . $this->email, // Updated here
            'button_params'     => [],
            'button_text'       => trans('emails.invitation.button_text'),
            'expiration_notice' => trans('emails.invitation.expiration_notice', ['hours' => config('constants.expiration_invitation')]),
            'signature'         => trans('emails.invitation.signature'),
        ];

        return $this->subject($content['subject'])
                    ->markdown('emails.invitation_resend')
                    ->with(['content' => $content]);
    }
}