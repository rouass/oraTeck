<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class EmergencyAccess extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'hospital_id',
        'authorized_by_user_id',
        'reason',
        'status',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function authorizedBy()
    {
        return $this->belongsTo(User::class, 'authorized_by_user_id');
    }

    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class, 'emergency_access_id');
    }

    public function authorize($adminUserId)
    {
        $this->status = 'authorized';
        $this->authorized_by_user_id = $adminUserId;
        $this->expires_at = now()->addHours(24);
        $this->save();
        
        return $this;
    }

    public function complete()
    {
        $this->status = 'completed';
        $this->save();
        
        return $this;
    }

    public function reject($adminUserId)
    {
        $this->status = 'rejected';
        $this->authorized_by_user_id = $adminUserId;
        $this->save();
        
        return $this;
    }

    public function isActive()
    {
        return $this->status === 'authorized' && $this->expires_at > now();
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}