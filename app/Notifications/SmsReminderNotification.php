<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Twilio\TwilioChannel;
use NotificationChannels\Twilio\TwilioSmsMessage;
use App\Models\Reminder;
use Illuminate\Support\Facades\Log;

class SmsReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private $reminder;
    private $fromNumber;
    private $twilioConfig;

    public function __construct(Reminder $reminder)
    {
        $this->reminder = $reminder;
        
        $this->fromNumber = config('services.twilio.from');
        $this->twilioConfig = [
            'sid' => config('services.twilio.sid'),
            'token' => config('services.twilio.token'),
            'enabled' => config('services.twilio.enabled'),
        ];
    }

    public function via($notifiable)
    {
        return [TwilioChannel::class];
    }

    public function toTwilio($notifiable)
    {

        if (empty($this->fromNumber)) {
            throw new \Exception('Twilio from number is not configured');
        }

        return TwilioSmsMessage::create()
            ->content($this->reminder->message)
            ->from($this->fromNumber);
    }

    public function shouldSend($notifiable, $channel)
    {
        if (!$this->twilioConfig['enabled']) {
            return false;
        }

        if (empty($this->twilioConfig['sid']) || empty($this->twilioConfig['token']) || empty($this->fromNumber)) {
            return false;
        }

        $phoneNumber = $notifiable->routeNotificationForTwilio();
        if (empty($phoneNumber)) {
            return false;
        }
        return true;
    }
}