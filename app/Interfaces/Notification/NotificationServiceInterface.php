<?php

namespace App\Interfaces\Notification;

interface NotificationServiceInterface {
    public function getActiveReminders(int $patientId);
}