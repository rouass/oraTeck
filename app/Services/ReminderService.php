<?php

namespace App\Services;

use App\Models\Reminder;
use App\Models\Appointment;
use App\Models\MedicationPrescription;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReminderService
{
    public function createAppointmentReminder(Appointment $appointment): ?Reminder
    {
        try {
            $appointmentTime = Carbon::createFromTimestamp($appointment->date_hour);
            $reminderTime = $appointmentTime->copy()->subHours(24);
            
            if ($reminderTime->isPast()) {

                return null;
            }

            $message = $this->generateAppointmentMessage($appointment);

            $reminder = Reminder::create([
                'type' => 'appointment',
                'reminderable_type' => Appointment::class,
                'reminderable_id' => $appointment->id,
                'patient_id' => $appointment->patient_id,
                'scheduled_at' => $reminderTime->timestamp,
                'message' => $message,
                'is_active' => true
            ]);


            return $reminder;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function createMedicationReminders(Prescription $prescription): array
    {
        $reminders = [];
        
            $medicationPrescriptions = $prescription->medicationPrescriptions;
            
            foreach ($medicationPrescriptions as $medPrescription) {
                $medicationReminders = $this->createMedicationReminderSchedule($medPrescription);
                $reminders = array_merge($reminders, $medicationReminders);
            }
        return $reminders;
    }

    private function createMedicationReminderSchedule(MedicationPrescription $medPrescription): array
    {
        $reminders = [];
        $prescription = $medPrescription->prescription;
        
        $frequency = $this->parseFrequency($medPrescription->frequency);
        $duration = (int) $medPrescription->duration;
        
        $startDate = Carbon::createFromTimestamp($prescription->start_date);
        

        for ($day = 0; $day < $duration; $day++) {
            $currentDate = $startDate->copy()->addDays($day);
            
            $dailyTimes = $this->generateDailyTimes($frequency, $currentDate);
            
            foreach ($dailyTimes as $medicationTime) {
                $reminderTime = $medicationTime->copy()->subHour();
                
                if ($reminderTime->isFuture()) {
                    $message = $this->generateMedicationMessage($medPrescription, $medicationTime);
                    
                    $reminder = Reminder::create([
                        'type' => 'medication',
                        'reminderable_type' => MedicationPrescription::class,
                        'reminderable_id' => $medPrescription->id,
                        'patient_id' => $prescription->patient_id,
                        'scheduled_at' => $reminderTime->timestamp,
                        'message' => $message,
                        'is_active' => true
                    ]);
                    
                    $reminders[] = $reminder;
                    
                }
            }
        }
        
        return $reminders;
    }

    private function parseFrequency(string $frequency): int
    {
        $frequency = strtolower($frequency);
        
        if (preg_match('/(\d+)/', $frequency, $matches)) {
            return (int) $matches[1];
        }
        
        if (strpos($frequency, 'once') !== false || strpos($frequency, '1') !== false) {
            return 1;
        } elseif (strpos($frequency, 'twice') !== false || strpos($frequency, '2') !== false) {
            return 2;
        } elseif (strpos($frequency, 'thrice') !== false || strpos($frequency, '3') !== false) {
            return 3;
        }
        
        return 1;
    }

    private function generateDailyTimes(int $frequency, Carbon $date): array
    {
        $times = [];
        
        $timeSlots = [
            1 => ['08:00'],
            2 => ['08:00', '20:00'],
            3 => ['08:00', '14:00', '20:00'], 
            4 => ['08:00', '12:00', '16:00', '20:00'], 

        ];
        
        $slots = $timeSlots[$frequency] ?? $timeSlots[1];
        
        foreach ($slots as $timeSlot) {
            $time = $date->copy()->setTimeFromTimeString($timeSlot);
            $times[] = $time;
        }
        
        return $times;
    }

    private function generateAppointmentMessage(Appointment $appointment): string
    {
        $appointmentTime = Carbon::createFromTimestamp($appointment->date_hour);
        
        $doctorName = '';
        if ($appointment->doctor && $appointment->doctor->user) {
            $doctorName = 'Dr. ' . $appointment->doctor->user->first_name . ' ' . $appointment->doctor->user->last_name;
        }
        
        $location = '';
        if ($appointment->department) {
            $location = $appointment->department->name;
        }
        
        return "Reminder: You have an appointment with {$doctorName} tomorrow ({$appointmentTime->format('l, F j')}) at {$appointmentTime->format('g:i A')} in {$location}. Please arrive 15 minutes early. If you need to reschedule, please contact us as soon as possible.";
    }

    private function generateMedicationMessage(MedicationPrescription $medPrescription, Carbon $medicationTime): string
    {
        $medicationName = $medPrescription->medication->name;
        $dosage = $medPrescription->dosage;
        $timeStr = $medicationTime->format('g:i A');
        
        return "Medication Reminder: Please take {$medicationName} ({$dosage}) at {$timeStr}. Set a timer now so you don't forget!";
    }

    public function processPendingReminders(): int
    {
        $pendingReminders = Reminder::pending()->get();
        $processed = 0;
        
        
        if (class_exists('App\Services\NotificationService')) {
            $notificationService = new \App\Services\NotificationService();
            
            foreach ($pendingReminders as $reminder) {
                
                $results = $notificationService->sendReminder($reminder);
                
                if ($results['web'] || $results['sms']) {
                    $processed++;
                }
            }
        }
        
        return $processed;
    }

    public function deleteExpiredReminders(): int
    {
        $weekAgo = now()->subWeek()->timestamp;
        
        $deleted = Reminder::where('scheduled_at', '<', $weekAgo)
                          ->where('is_active', false)
                          ->delete();
        
        return $deleted;
    }
   
}