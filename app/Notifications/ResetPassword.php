<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;

class ResetPassword extends ResetPasswordNotification
{
    public function toMail($notifiable)
    {
        $frontendUrl = config('app.frontend_url');
        $resetUrl = "{$frontendUrl}/reset-password?token={$this->token}&email=" . urlencode($notifiable->email);

        return (new MailMessage)
            ->subject(trans('messages.auth.password_reset_subject'))
            ->line(trans('messages.auth.password_reset_request'))
            ->action(trans('messages.auth.reset_password_action'), $resetUrl)
            ->line(trans('messages.auth.password_reset_ignore'));
    }
}