<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;


class Report extends Model
{
    protected $fillable = ['content', 'diagnostic', 'period', 'consultation_date', 'document_id', 'doctor_id','patient_id','department_id', 'appointment_id'  ];
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
    
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }

}