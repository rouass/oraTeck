<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class MedicalRecord extends Model {
    use SoftDeletes;
    
    protected $fillable = ['description_summarization', 'patient_id', 'created_by', 'last_updated_by'];
    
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
    
    public function getId()
    {
        return $this->attributes['id'];
    }
    
    public function getDescriptionSummarization()
    {
        return $this->attributes['description_summarization'];
    }
    
    public function getPatientId()
    {
        return $this->attributes['patient_id'];
    }
    
    public function getCreatedBy()
    {
        return $this->attributes['created_by'];
    }
    
    public function getLastUpdatedBy()
    {
        return $this->attributes['last_updated_by'];
    }
    
    public function getCreatedAt()
    {
        return $this->attributes['created_at'];
    }
    
    public function getUpdatedAt()
    {
        return $this->attributes['updated_at'];
    }
    
    public function getDeletedAt()
    {
        return $this->attributes['deleted_at'] ?? null;
    }
    
    public function setId($value)
    {
        $this->attributes['id'] = $value;
    }
    
    public function setDescriptionSummarization($value)
    {
        $this->attributes['description_summarization'] = $value;
    }
    
    public function setPatientId($value)
    {
        $this->attributes['patient_id'] = $value;
    }
    
    public function setCreatedBy($value)
    {
        $this->attributes['created_by'] = $value;
    }
    
    public function setLastUpdatedBy($value)
    {
        $this->attributes['last_updated_by'] = $value;
    }
    
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}