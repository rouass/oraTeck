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
        private readonly PrescriptionNotificationService $prescriptionNotificationService
    ) {}

    public function getActiveReminders(int $patientId)
    {
        $reminders = PrescriptionReminder::where('patient_id', $patientId)
            ->where('is_active', true)
            ->where('reminder_time', '>', now()->timestamp)
            ->with([
                'medication' => function($query) {
                    $query->select([
                        'id', 'name', 'brand_name', 'generic_name', 
                        'dosage_form', 'dosage_strength', 'route',
                        'dosage_instructions', 'side_effects', 'warnings'
                    ]);
                },
                'prescription' => function($query) {
                    $query->select(['id', 'instructions', 'start_date', 'end_date']);
                    $query->with(['medications' => function($medQuery) {
                        $medQuery->select([
                            'medications.id', 'medications.name', 
                            'medication_prescriptions.dosage',
                            'medication_prescriptions.frequency',
                            'medication_prescriptions.duration',
                            'medication_prescriptions.prescription_id'
                        ]);
                    }]);
                }
            ])
            ->orderBy('reminder_time')
            ->get();

        return $reminders->map(function ($reminder) {
            $medicationData = $reminder->medication ? $reminder->medication->toArray() : [];
            
            if ($reminder->prescription && $reminder->prescription->medications) {
                $pivotMedication = $reminder->prescription->medications
                    ->where('id', $reminder->medication_id)
                    ->first();
                    
                if ($pivotMedication && $pivotMedication->pivot) {
                    $medicationData['dosage'] = $pivotMedication->pivot->dosage;
                    $medicationData['frequency'] = $pivotMedication->pivot->frequency;
                    $medicationData['duration'] = $pivotMedication->pivot->duration;
                }
            }

            if (!isset($medicationData['route']) || empty($medicationData['route'])) {
                $medicationData['route'] = 'oral';
            }

            return [
                'id' => $reminder->id,
                'prescription_id' => $reminder->prescription_id,
                'patient_id' => $reminder->patient_id,
                'medication_id' => $reminder->medication_id,
                'reminder_time' => $reminder->reminder_time,
                'is_sent' => $reminder->is_sent,
                'is_active' => $reminder->is_active,
                'notification_sent_at' => $reminder->notification_sent_at,
                'created_at' => $reminder->created_at,
                'updated_at' => $reminder->updated_at,
                'deleted_at' => $reminder->deleted_at,
                'description' => $reminder->description ?: ($medicationData['name'] ?? 'Medication') . ' reminder',
                'category' => $reminder->category ?? 'personal',
                'medication' => $medicationData,
                'prescription' => $reminder->prescription ? [
                    'id' => $reminder->prescription->id,
                    'instructions' => $reminder->prescription->instructions,
                    'start_date' => $reminder->prescription->start_date,
                    'end_date' => $reminder->prescription->end_date,
                ] : null
            ];
        });
    }

    private function createRemindersForExistingPrescriptions(int $patientId)
    {
        $prescriptions = Prescription::where('patient_id', $patientId)
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>', now()->timestamp);
            })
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
