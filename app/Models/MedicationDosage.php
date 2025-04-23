<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationDosage extends Model
{
    protected $fillable = [
        'medication_id',
        'patient_group',
        'condition', 
        'min_age',
        'max_age',
        'min_weight',
        'max_weight',
        'dosage_form',
        'route',
        'initial_dose',
        'maintenance_dose',
        'max_dose',
        'dose_units',
        'frequency',
        'with_food',
        'instructions',
        'duration',
    ];

    protected $casts = [
        'with_food' => 'boolean',
    ];

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }
}