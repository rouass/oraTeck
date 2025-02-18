<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = ['gender', 'blood_group'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'patient_id');
    }
    protected $casts = [
        'created_at' => 'bigInteger',
        'updated_at' => 'bigInteger',
    ];
    public $timestamps = false;

}
