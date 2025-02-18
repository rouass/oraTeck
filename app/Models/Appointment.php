<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'hour', 'status', 'doctor_id', 'patient_id', 'department_id'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    // protected $casts = [
    //     'date' => 'bigInteger',
    //     'hour' => 'bigInteger',
    // ];
    public $timestamps = false;

}
