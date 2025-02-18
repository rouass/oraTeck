<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = ['instructions', 'start_date', 'end_date', 'patient_id'];


    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medications()
    {
        return $this->belongsToMany(Medication::class)->withPivot('dosage', 'frequency', 'duration');
    }

    protected $casts = [
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];
}
