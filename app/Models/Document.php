<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class Document extends Model {
    use SoftDeletes;
    
    protected $fillable = ['title','file_path','medical_record_id','document_type','created_by','hospital_id','department_id'];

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

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function accessLogs()
    {
        return $this->morphMany(AccessLog::class, 'resource');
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