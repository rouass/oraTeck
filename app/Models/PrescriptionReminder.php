<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use DateTimeInterface;

class PrescriptionReminder extends Model
{
    protected $fillable = [
        'prescription_id', 
        'patient_id', 
        'medication_id', 
        'reminder_time', 
        'is_sent', 
        'is_active',
        'notification_sent_at'
    ];

    protected $casts = [
        'reminder_time' => 'integer',
        'is_sent' => 'boolean',
        'is_active' => 'boolean',
        'notification_sent_at' => 'integer'
    ];

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}