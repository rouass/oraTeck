<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;
use App\Services\ReminderService;

class Prescription extends Model
{
    protected $fillable = ['instructions', 'start_date',  'patient_id','doctor_id'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicationPrescriptions()
    {
        return $this->hasMany(MedicationPrescription::class);
    }

    public function medications()
    {
        return $this->belongsToMany(Medication::class, 'medication_prescriptions')
            ->withPivot('dosage', 'frequency', 'duration');
    }

    public function reminders()
    {
        return $this->hasMany(PrescriptionReminder::class);
    }
    
    public function hasActiveReminders(): bool
    {
        return $this->reminders()->where('is_active', true)->exists();
    }
    
    public function cancelReminders(): int
    {
        return $this->reminders()->where('is_active', true)
            ->where('is_sent', false)
            ->update(['is_active' => false]);
    }

    protected static function boot()
    {
        parent::boot();
        static::created(function ($prescription) {
                $reminderService = app(\App\Services\ReminderService::class);
                $reminderService->createMedicationReminders($prescription);
        });
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
    
    public function getId(): string
    {
        return (string) $this->getAttribute('id');
    }
    
    public function getInstructions(): string
    {
        return $this->getAttribute('instructions');
    }
    
    public function getStartDate(): ?string
    {
        return $this->getAttribute('start_date');
    }
    
    public function getPatientId(): string
    {
        return (string) $this->getAttribute('patient_id');
    }
    
    public function getDoctorId(): string
    {
        return (string) $this->getAttribute('doctor_id');
    }
    
    public function setInstructions(string $instructions): self
    {
        $this->setAttribute('instructions', $instructions);
        return $this;
    }
    
    public function setStartDate(?string $startDate): self
    {
        $this->setAttribute('start_date', $startDate);
        return $this;
    }
   
    public function setPatientId(string $patientId): self
    {
        $this->setAttribute('patient_id', $patientId);
        return $this;
    }
    
    public function setDoctorId(string $doctorId): self
    {
        $this->setAttribute('doctor_id', $doctorId);
        return $this;
    }
}