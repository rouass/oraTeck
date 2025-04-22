<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Exam extends Model
{
    protected $fillable = ['type','result','document_id','doctor_id','notes'];

    protected $casts = [
        'performed_at' => 'datetime',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function getPatient()
    {
        return $this->document->medicalRecord->patient;
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}