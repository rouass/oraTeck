<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Allergy extends Model
{
    use HasFactory;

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
