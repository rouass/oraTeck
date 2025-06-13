<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ReminderService;
use App\Services\NotificationService;
use App\Models\Reminder;
use App\Models\Appointment;
use Carbon\Carbon;

class ProcessReminders extends Command
{
    protected $signature = 'reminders:process {--force} {--dry-run} {--test-appointment=}';
    protected $description = 'Process pending reminders and send notifications';

    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        $isForce = $this->option('force');
        $testAppointmentId = $this->option('test-appointment');
        
        if ($testAppointmentId) {
            return $this->createTestReminder($testAppointmentId);
        }
        
        $pendingQuery = Reminder::where('is_active', true);
        
        if (!$isForce) {
            $pendingQuery->where('scheduled_at', '<=', now()->timestamp);
        }
        
        $pendingReminders = $pendingQuery->where(function($q) {
            $q->where('sent_web', false)->orWhere('sent_sms', false);
        })->orderBy('scheduled_at')->get();

        if ($pendingReminders->isEmpty()) {
            $this->showUpcomingReminders();
            return 0;
        }
        
        if ($isDryRun) {
            $this->table(
                ['ID', 'Type', 'Patient', 'Scheduled', 'Due', 'Message Preview'],
                $pendingReminders->map(function($reminder) {
                    $scheduledTime = Carbon::createFromTimestamp($reminder->scheduled_at);
                    $dueTime = $scheduledTime->diffForHumans();
                    
                    return [
                        $reminder->id,
                        $reminder->type,
                        $reminder->patient_id,
                        $scheduledTime->format('Y-m-d H:i:s'),
                        $dueTime,
                        substr($reminder->message, 0, 50) . '...'
                    ];
                })
            );
            return 0;
        }

        $notificationService = resolve(NotificationService::class);
        $reminderService = resolve(ReminderService::class);
        $processed = 0;
        
        foreach ($pendingReminders as $reminder) {
            try {
                $results = $notificationService->sendReminder($reminder);
                
                if ($results['web'] || $results['sms']) {
                    $processed++;
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
        $reminderService->deleteExpiredReminders();
        $this->showUpcomingReminders();

        return 0;
    }
    
    private function createTestReminder($appointmentId)
    {
        $appointment = Appointment::find($appointmentId);
        
        if (!$appointment) {
            return 1;
        }
        
        $reminderService = resolve(ReminderService::class);
        $reminder = $reminderService->createTestReminder($appointment);
        
        return $reminder ? 0 : 1;
    }
    
    private function showUpcomingReminders()
    {
        $upcoming = Reminder::where('is_active', true)
            ->where('scheduled_at', '>', now()->timestamp)
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();
            
        if ($upcoming->isNotEmpty()) {
            $this->table(
                ['ID', 'Type', 'Patient', 'Scheduled For', 'Time Until'],
                $upcoming->map(function($reminder) {
                    $scheduledTime = Carbon::createFromTimestamp($reminder->scheduled_at);
                    
                    return [
                        $reminder->id,
                        $reminder->type,
                        $reminder->patient_id,
                        $scheduledTime->format('Y-m-d H:i:s'),
                        $scheduledTime->diffForHumans()
                    ];
                })
            );
        }
    }
}