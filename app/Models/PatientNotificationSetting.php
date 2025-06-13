<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientNotificationSetting extends Model
{
    protected $fillable = [
        'patient_id',
        'receive_sms_notifications',
        'receive_in_app_notifications',
        'receive_appointment_reminders',
        'receive_prescription_reminders',
        'appointment_reminder_hours',
        'medication_reminder_minutes'
    ];

    protected $casts = [
        'receive_sms_notifications' => 'boolean',
        'receive_in_app_notifications' => 'boolean',
        'receive_appointment_reminders' => 'boolean',
        'receive_prescription_reminders' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}