<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'file_path', 'medical_record_id', ];
    // protected $fillable = ['title', 'file_path', 'visibility', 'owner_id', 'medical_record_id', ];


    // public function owner()
    // {
    //     return $this->belongsTo(User::class, 'owner_id');
    // }

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    // public function accessibleDoctors()
    // {
    //     return $this->belongsToMany(User::class, 'document_doctor', 'document_id', 'doctor_id');
    // }
    public function prescription() {
        return $this->hasOne(Prescription::class);
    }

    public function report() {
        return $this->hasOne(Report::class);
    }

    public function exam() {
        return $this->hasOne(Exam::class);
    }
    protected $casts = [
        'created_at' => 'bigInteger',
        'updated_at' => 'bigInteger',
    ];
}
