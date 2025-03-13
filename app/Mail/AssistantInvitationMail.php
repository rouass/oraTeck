<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class AssistantInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $user;

    public function __construct($token, User $user)
    {
        $this->token = $token;
        $this->user = $user;
    }

    public function build()
    {
        $url = url("/assistant/invite/{$this->token}?email=" . urlencode($this->user->email));

        return $this->subject('Assistant Invitation')
                    ->markdown('emails.assistant_invitation')
                    ->with([
                        'url'  => $url,
                        'name' => $this->user->first_name,
                    ]);
    }
}