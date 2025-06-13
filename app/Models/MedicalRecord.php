<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class MedicalRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'description_summarization',
        'patient_id',
        'hospital_id',
        'created_by',
        'last_updated_by',
        'summary_last_updated',
        'processed_documents_count',
        'medical_entities',
        'summary_metadata',
        'summarization_method'
    ];

    protected $casts = [
        'processed_documents_count' => 'integer',
        'summary_last_updated' => 'datetime',
        'medical_entities' => 'array',
        'summary_metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function createdByAssistant()
    {
        return $this->belongsTo(Assistant::class, 'created_by');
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

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeForHospital($query, $hospitalId)
    {
        return $query->where('hospital_id', $hospitalId);
    }

    public function incrementProcessedDocuments()
    {
        $this->increment('processed_documents_count');
        $this->update(['summary_last_updated' => now()]);
        
        \Log::info("Medical record processed documents incremented", [
            'medical_record_id' => $this->id,
            'processed_documents_count' => $this->processed_documents_count,
            'summary_last_updated' => $this->summary_last_updated
        ]);
        
        return true;
    }

    public function decrementProcessedDocuments()
    {
        $this->decrement('processed_documents_count');
        $this->update(['summary_last_updated' => now()]);
        
        \Log::info("Medical record processed documents decremented", [
            'medical_record_id' => $this->id,
            'processed_documents_count' => $this->processed_documents_count,
            'summary_last_updated' => $this->summary_last_updated
        ]);
        
        return true;
    }

    public function updateSummaryTimestamp()
    {
        return $this->update(['summary_last_updated' => now()]);
    }

    public function getUnprocessedDocuments()
    {
        return $this->documents()
                   ->where('processing_status', 'pending')
                   ->whereNotNull('file_path')
                   ->get();
    }

    public function getActualProcessedDocumentsCount()
    {
        return $this->documents()
                   ->where('processing_status', 'completed')
                   ->count();
    }

    public function getId()
    {
        return $this->id;
    }

    public function getDescriptionSummarization()
    {
        return $this->description_summarization;
    }

    public function getPatientId()
    {
        return $this->patient_id;
    }

    public function getHospitalId()
    {
        return $this->hospital_id;
    }

    public function getCreatedBy()
    {
        return $this->created_by;
    }

    public function getLastUpdatedBy()
    {
        return $this->last_updated_by;
    }

    public function getSummaryLastUpdated()
    {
        return $this->summary_last_updated;
    }

    public function getProcessedDocumentsCount()
    {
        return $this->processed_documents_count ?? 0;
    }

    public function getMedicalEntities()
    {
        return $this->medical_entities;
    }

    public function getSummaryMetadata()
    {
        return $this->summary_metadata;
    }

    public function setDescriptionSummarization($value)
    {
        $this->description_summarization = $value;
    }

    public function setPatientId($value)
    {
        $this->patient_id = $value;
    }

    public function setHospitalId($value)
    {
        $this->hospital_id = $value;
    }

    public function setCreatedBy($value)
    {
        $this->created_by = $value;
    }

    public function setLastUpdatedBy($value)
    {
        $this->last_updated_by = $value;
    }
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}