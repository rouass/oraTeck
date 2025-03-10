<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = ['description_summarization','patient_id'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

}