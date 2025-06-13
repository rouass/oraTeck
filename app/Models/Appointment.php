<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;
use Carbon\Carbon;
use App\Services\ReminderService;

class Appointment extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'date_hour',
        'status', 
        'doctor_id',
        'patient_id',
        'department_id',
        'hospital_id',
        'created_by',
        'notes'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function createdByUser()
    {
        return $this->belongsTo(Assistant::class, 'created_by');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function reminders()
    {
        return $this->morphMany(Reminder::class, 'reminderable');
    }

    protected static function boot()
{
    parent::boot();
    
    static::created(function ($appointment) {
        try {
            $reminderService = app(\App\Services\ReminderService::class);
            $reminderService->createAppointmentReminder($appointment);
            
            \Log::info('Appointment reminder creation triggered', [
                'appointment_id' => $appointment->id
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to create appointment reminder in boot method', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    });
}

    public function scopeSearch($query, $search)
    {
        if (!empty($search)) {
            return $query->where('status', 'LIKE', "%{$search}%")
                        ->orWhere('notes', 'LIKE', "%{$search}%")
                        ->orWhere('reason', 'LIKE', "%{$search}%");
        }
        
        return $query;
    }

    public function scopeFilterByDate($query, $date)
    {
        if (!empty($date)) {
            $parsedDate = Carbon::parse($date)->format('Y-m-d');
            return $query->whereDate('date_hour', $parsedDate);
        }
        return $query;
    }

    public function scopeFilterByDoctor($query, $doctorId)
    {
        if (!empty($doctorId)) {
            return $query->where('doctor_id', $doctorId);
        }
        return $query;
    }

    public function scopeFilterByStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}