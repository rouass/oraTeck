<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class MedicationPrescription extends Model
{
    protected $fillable = ['medication_id','prescription_id','dosage','frequency','duration'];

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function reminders()
    {
        return $this->morphMany(Reminder::class, 'reminderable');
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
    
    public function getMedicationId(): string
    {
        return (string) $this->getAttribute('medication_id');
    }
    
    public function getPrescriptionId(): string
    {
        return (string) $this->getAttribute('prescription_id');
    }
    
    public function getDosage(): string
    {
        return $this->getAttribute('dosage');
    }
    
    public function getFrequency(): string
    {
        return $this->getAttribute('frequency');
    }
    
    public function getDuration(): string
    {
        return $this->getAttribute('duration');
    }
    
    public function setMedicationId(string $medicationId): self
    {
        $this->setAttribute('medication_id', $medicationId);
        return $this;
    }
    
    public function setPrescriptionId(string $prescriptionId): self
    {
        $this->setAttribute('prescription_id', $prescriptionId);
        return $this;
    }
    
    public function setDosage(string $dosage): self
    {
        $this->setAttribute('dosage', $dosage);
        return $this;
    }
    
    public function setFrequency(string $frequency): self
    {
        $this->setAttribute('frequency', $frequency);
        return $this;
    }
    
    public function setDuration(string $duration): self
    {
        $this->setAttribute('duration', $duration);
        return $this;
    }
}