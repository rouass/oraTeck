<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use DateTimeInterface;

class HospitalPatient extends Pivot
{
    protected $table = 'hospital_patient';
    
    protected $fillable = ['hospital_id', 'patient_id', 'registered_at'];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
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