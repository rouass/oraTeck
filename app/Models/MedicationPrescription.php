<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationPrescription extends Model
{
    protected $fillable = ['medication_id','prescription_id','dosage','frequency','duration'];

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

}