<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use DateTimeInterface;

class DepartmentPatient extends Pivot
{
    protected $table = 'department_patient';
    
    protected $fillable = ['department_id', 'patient_id', 'registered_at'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int
    {
        return $date->getTimestamp();
    }
}