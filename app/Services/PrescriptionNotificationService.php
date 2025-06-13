<?php

namespace App\Services;

use App\Models\Prescription;
use App\Models\PrescriptionReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PrescriptionNotificationService
{
    private array $frequencyMap = [
        '1 fois par jour' => ['times' => ['08:00'], 'interval' => 1],
        '2 fois par jour' => ['times' => ['08:00', '20:00'], 'interval' => 1],
        '3 fois par jour' => ['times' => ['08:00', '14:00', '20:00'], 'interval' => 1],
        'Toutes les 4 heures' => ['times' => ['08:00', '12:00', '16:00', '20:00'], 'interval' => 1],
        'Au besoin' => ['times' => [], 'interval' => 1],
    ];

    public function createDoseReminders(Prescription $prescription): void
    {
        try {
            $prescriptionWithMeds = Prescription::with(['medications' => function($query) {
                $query->withPivot(['dosage', 'frequency', 'duration']);
            }])->find($prescription->getId());

            $startDate = Carbon::createFromTimestamp($prescription->getStartDate());
            
            foreach ($prescriptionWithMeds->medications as $medication) {
                $pivot = $medication->pivot;
                $frequency = $pivot->frequency;
                $duration = $pivot->duration;

                $durationDays = $this->parseDuration($duration);

                $frequencyData = $this->parseFrequency($frequency);
              

                $endDate = $startDate->copy()->addDays($durationDays);
                $currentDate = $startDate->copy();

                while ($currentDate->lte($endDate)) {
                    foreach ($frequencyData['times'] as $time) {
                        $reminderDateTime = $currentDate->copy();
                        $timeParts = explode(':', $time);
                        $reminderDateTime->setHour((int)$timeParts[0])
                                       ->setMinute((int)$timeParts[1])
                                       ->setSecond(0);

                        if ($reminderDateTime->isFuture()) {
                            $this->createReminder(
                                $prescription->getId(),
                                $prescription->getPatientId(),
                                $medication->id,
                                $reminderDateTime->timestamp,
                                $medication->name . ' - ' . $pivot->dosage
                            );
                        }
                    }
                    
                    $currentDate->addDays($frequencyData['interval']);
                }
            }

        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function parseFrequency(string $frequency): array
    {
        return $this->frequencyMap[$frequency] ?? ['times' => [], 'interval' => 1];
    }

    private function parseDuration(string $duration): int
    {
        if (preg_match('/(\d+)\s*jours?/', $duration, $matches)) {
            return (int)$matches[1];
        }
        return 0;
    }

    private function createReminder(int $prescriptionId, string $patientId, int $medicationId, int $reminderTime, string $description): void
    {
        PrescriptionReminder::create([
            'prescription_id' => $prescriptionId,
            'patient_id' => $patientId,
            'medication_id' => $medicationId,
            'reminder_time' => $reminderTime,
            'is_sent' => false,
            'is_active' => true,
            'description' => $description,
            'category' => 'personal',
            'created_at' => now(),
        ]);
    }

    public function deactivateReminders(string $prescriptionId, ?string $medicationId = null): void
    {
        $query = PrescriptionReminder::where('prescription_id', $prescriptionId);
        
        if ($medicationId) {
            $query->where('medication_id', $medicationId);
        }
        
        $query->update(['is_active' => false]);
    }
}
