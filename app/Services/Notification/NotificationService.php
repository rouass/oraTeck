<?php

namespace App\Services\Notification;

use App\Interfaces\Notification\NotificationServiceInterface;
use App\Interfaces\Notification\PatientNotificationSettingRepositoryInterface;
use App\Services\PrescriptionNotificationService;
use App\Models\PatientNotificationSetting;
use App\Models\PrescriptionReminder;
use App\Models\Prescription;

class NotificationService implements NotificationServiceInterface
{

    public function __construct(
        private readonly PatientNotificationSettingRepositoryInterface $settingsRepo,
        private readonly  PrescriptionNotificationService $prescriptionNotificationService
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

        foreach ($prescriptions as $prescription) {
            $this->prescriptionNotificationService->createDoseReminders($prescription);
        }
    }
}


















 // public function getPatientNotificationSettings(int $patientId)
    // {
    //     return $this->settingsRepo->getOrCreateSettings($patientId);
    // }

    // public function updateNotificationSettings(int $patientId, array $data)
    // {
    //     $settings = $this->settingsRepo->getOrCreateSettings($patientId);

    //     if (isset($data['receive_prescription_notifications'])) {
    //         $settings->receive_prescription_notifications = $data['receive_prescription_notifications'];
    //     }

    //     if (isset($data['receive_prescription_reminders'])) {
    //         $settings->receive_prescription_reminders = $data['receive_prescription_reminders'];

    //         if (!$data['receive_prescription_reminders']) {
    //             $this->deactivatePatientReminders($patientId);
    //         } else {
    //             $this->createRemindersForExistingPrescriptions($patientId);
    //         }
    //     }

    //     $this->settingsRepo->saveSettings($settings);
    //     return $settings;
    // }

        // public function toggleReminder(int $patientId, int $reminderId)
    // {
    //     $reminder = PrescriptionReminder::where('id', $reminderId)
    //         ->where('patient_id', $patientId)
    //         ->first();

    //     if (!$reminder) {
    //         return [
    //             'success' => false,
    //             'error' => 'Reminder not found or does not belong to this patient'
    //         ];
    //     }

    //     $reminder->is_active = !$reminder->is_active;
    //     $reminder->save();

    //     return [
    //         'success' => true,
    //         'reminder' => $reminder
    //     ];
    // }

    // private function deactivatePatientReminders(int $patientId)
    // {
    //     return PrescriptionReminder::where('patient_id', $patientId)
    //         ->where('is_sent', false)
    //         ->where('is_active', true)
    //         ->update(['is_active' => false]);
    // }