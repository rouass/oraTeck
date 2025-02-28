<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllergyMedication extends Model
{
    protected $fillable = ['medication_id', 'allergy_id'];

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }

    public function allergy()
    {
        return $this->belongsTo(Allergy::class);
    }
    
}