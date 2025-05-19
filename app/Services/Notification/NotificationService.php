<?php

namespace App\Services\Notification;

use App\Interfaces\Notification\NotificationServiceInterface;
use App\Services\PrescriptionNotificationService;
use App\Models\PatientNotificationSetting;
use App\Models\PrescriptionReminder;
use App\Models\Prescription;

class NotificationService implements NotificationServiceInterface
{

    public function __construct(
        ) {}

    public function getActiveReminders(int $patientId)
    {
        return PrescriptionReminder::where('patient_id', $patientId)
            ->where('is_active', true)
            ->where('reminder_time', '>', now()->timestamp)
            ->with(['medication', 'prescription'])
            ->orderBy('reminder_time')
            ->get();
    }

    private function createRemindersForExistingPrescriptions(int $patientId)
    {
        $prescriptions = Prescription::where('patient_id', $patientId)
            ->where('end_date', '>', now()->timestamp)
            ->with('medications')
            ->get();

        if ($prescriptions->isEmpty()) {
            return;
        }
    }
}