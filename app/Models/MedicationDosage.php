<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationDosage extends Model
{
    protected $fillable = [
        'medication_id',
        'patient_group', // e.g., 'adult', 'pediatric', 'geriatric'
        'condition',     // specific condition this dosage applies to
        'min_age',
        'max_age',
        'min_weight',
        'max_weight',
        'dosage_form',   // e.g., 'tablet', 'capsule', 'liquid'
        'route',         // administration route
        'initial_dose',
        'maintenance_dose',
        'max_dose',
        'dose_units',    // e.g., 'mg', 'ml'
        'frequency',     // e.g., 'once daily', 'twice daily'
        'with_food',     // boolean
        'instructions',  // additional instructions
        'duration',      // recommended duration
    ];

    protected $casts = [
        'with_food' => 'boolean',
    ];

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }
}