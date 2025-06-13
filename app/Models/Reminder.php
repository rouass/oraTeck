<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Reminder extends Model
{
    protected $fillable = [
        'type',
        'reminderable_type',
        'reminderable_id',
        'patient_id',
        'scheduled_at',
        'sent_web',
        'sent_sms',
        'web_sent_at',
        'sms_sent_at',
        'message',
        'is_active'
    ];

    protected $casts = [
        'sent_web' => 'boolean',
        'sent_sms' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function reminderable()
    {
        return $this->morphTo();
    }

    public function scopePending($query)
    {
        return $query->where('is_active', true)
                    ->where('scheduled_at', '<=', now()->timestamp)
                    ->where(function($q) {
                        $q->where('sent_web', false)
                          ->orWhere('sent_sms', false);
                    });
    }

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function markWebAsSent()
    {
        $this->update([
            'sent_web' => true,
            'web_sent_at' => now()->timestamp
        ]);
    }

    public function markSmsAsSent()
    {
        $this->update([
            'sent_sms' => true,
            'sms_sent_at' => now()->timestamp
        ]);
    }

    public function isFullySent(): bool
    {
        return $this->sent_web && $this->sent_sms;
    }
}