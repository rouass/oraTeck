<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;
use App\Services\ReminderService;
use Carbon\Carbon;
use Illuminate\Support\Str;

class Prescription extends Model
{
    protected $fillable = ['instructions',
     'start_date',  'patient_id','doctor_id',
        'verification_code', 'verification_hash', 'signed_at', 
        'doctor_signature', 'status', 'email_history', 'pdf_path'
    ];
    protected $casts = [
        'email_history' => 'array', // This will automatically handle JSON encoding/decoding
    ];
public function generateVerificationCode(): string
    {
        $code = Str::random(32);
        $this->verification_code = $code;
        $this->verification_hash = hash('sha256', $code . $this->id . config('app.key'));
        $this->save();
        return $code;
    }

    public function verifyCode(string $code): bool
    {
        return hash('sha256', $code . $this->id . config('app.key')) === $this->verification_hash;
    }

    public function signPrescription(string $signature): bool
    {
        $this->doctor_signature = $signature;
        $this->signed_at = Carbon::now();
        $this->status = 'signed';
        return $this->save();
    }

    public function isVerified(): bool
    {
        return !is_null($this->signed_at) && !is_null($this->doctor_signature);
    }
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

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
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