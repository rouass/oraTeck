<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Reminder;

class WebReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private $reminder;

    public function __construct(Reminder $reminder)
    {
        $this->reminder = $reminder;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'id' => $this->reminder->id,
            'type' => $this->reminder->type,
            'message' => $this->reminder->message,
            'scheduled_at' => $this->reminder->scheduled_at,
            'reminderable_type' => $this->reminder->reminderable_type,
            'reminderable_id' => $this->reminder->reminderable_id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->reminder->id,
            'type' => $this->reminder->type,
            'message' => $this->reminder->message,
            'title' => $this->getTitle(),
            'icon' => $this->getIcon(),
        ]);
    }

    private function getTitle(): string
    {
        return $this->reminder->type === 'appointment' 
            ? 'Appointment Reminder' 
            : 'Medication Reminder';
    }

    private function getIcon(): string
    {
        return $this->reminder->type === 'appointment' 
            ? 'calendar' 
            : 'pill';
    }
}