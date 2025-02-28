<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['title', 'file_path', 'medical_record_id',' document_type'];

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function report()
    {
        return $this->hasOne(Report::class);
    }

    public function exam()
    {
        return $this->hasOne(Exam::class);
    }
}
