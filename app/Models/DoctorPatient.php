<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class DoctorPatient extends Pivot
{
    use SoftDeletes;
    
    protected $table = 'doctor_patient';
    
    protected $fillable = ['doctor_id', 'patient_id', 'assigned_at', 'is_active'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}