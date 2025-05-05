<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class Document extends Model {
    use SoftDeletes;
    
    protected $fillable = ['title', 'file_path', 'medical_record_id', 'document_type', 'created_by', 'department_id'];
    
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
    
    public function createdByUser()
    {
        return $this->belongsTo(Doctor::class, 'created_by');
    }
    
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    
    public function accessLogs()
    {
        return $this->morphMany(AccessLog::class, 'resource');
    }
    
    public function getId()
    {
        return $this->attributes['id'];
    }
    
    public function getTitle()
    {
        return $this->attributes['title'];
    }
    
    public function getFilePath()
    {
        return $this->attributes['file_path'];
    }
    
    public function getMedicalRecordId()
    {
        return $this->attributes['medical_record_id'];
    }
    
    public function getDocumentType()
    {
        return $this->attributes['document_type'];
    }
    
    public function getCreatedBy()
    {
        return $this->attributes['created_by'];
    }
    
    public function getDepartmentId()
    {
        return $this->attributes['department_id'];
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
    
    public function setTitle($value)
    {
        $this->attributes['title'] = $value;
    }
    
    public function setFilePath($value)
    {
        $this->attributes['file_path'] = $value;
    }
    
    public function setMedicalRecordId($value)
    {
        $this->attributes['medical_record_id'] = $value;
    }
    
    public function setDocumentType($value)
    {
        $this->attributes['document_type'] = $value;
    }
    
    public function setCreatedBy($value)
    {
        $this->attributes['created_by'] = $value;
    }
    
    public function setDepartmentId($value)
    {
        $this->attributes['department_id'] = $value;
    }
    
    public function scopeByType($query, $type)
    {
        return $query->where('document_type', $type);
    }
    
    public function scopeSearch($query, $search)
    {
        if (!empty($search)) {
            return $query->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('document_type', 'LIKE', "%{$search}%");
        }
        
        return $query;
    }
    
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}