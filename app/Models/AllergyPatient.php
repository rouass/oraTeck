<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AllergyPatient extends Pivot
{
    use HasFactory;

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
