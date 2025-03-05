<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Allergy extends Model
{
    protected $fillable = ['name' , 'severity'];
    
    public function medications()
    {
        return $this->belongsToMany(Medication::class, 'allergy_medication');
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'allergy_patient')->withPivot(['document_path']);
    }

}
