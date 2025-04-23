<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class MedicalRecord extends Model {
    use SoftDeletes;
    
    protected $fillable = ['description_summarization','patient_id','created_by','last_updated_by'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function createdByDoctor()
    {
        return $this->belongsTo(Doctor::class, 'created_by');
    }

    public function lastUpdatedByDoctor()
    {
        return $this->belongsTo(Doctor::class, 'last_updated_by');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function reports()
    {
        return $this->hasManyThrough(Report::class, Document::class);
    }

    public function exams()
    {
        return $this->hasManyThrough(Exam::class, Document::class);
    }

    public function accessLogs()
    {
        return $this->morphMany(AccessLog::class, 'resource');
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}