<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllergyPatient extends Models
{
    protected $fillable = ['patient_id', 'allergy_id', 'document_path'];

    public function allergy()
    {
        return $this->belongsTo(Allergy::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    
}
