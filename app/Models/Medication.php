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
        'route',
        'side_effects',
        'warnings',
        'drug_interactions',
        'storage_instructions',
        'prescription_required'
    ];
    
    protected $casts = [
        'prescription_required' => 'boolean'
    ];
    
    public function allergies()
    {
        return $this->belongsToMany(Allergy::class, 'allergy_medications');
    }
    
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}