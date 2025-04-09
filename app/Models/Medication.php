<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Medication extends Model
{
    protected $fillable = [
        'name', 
        'description',
        'brand_name',
        'generic_name',
        'manufacturer',
        'drug_class',
        'indications',
        'contraindications',
        'dosage_form',
        'dosage_strength',
        'dosage_instructions',
        'side_effects',
        'warnings',
        'storage_instructions',
        'active_ingredients',
        'prescription_required'
    ];

    public function allergies()
    {
        return $this->belongsToMany(Allergy::class, 'allergy_medications');
    }

    public function prescriptions()
    {
        return $this->belongsToMany(Prescription::class)->withPivot('dosage', 'frequency', 'duration');
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}