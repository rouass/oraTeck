<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'file_path',
        'original_name',
        'mime_type',
        'medical_record_id',
        'document_type',
        'created_by',
        'department_id',
        'extracted_text',
        'summary',
        'processing_status',
        'processing_error',
        'processed_at',
        'nlp_metadata',
        'medical_entities'
    ];

    protected $casts = [
        'nlp_metadata' => 'array',
        'medical_entities' => 'array',
    ];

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

    public function scopeProcessed($query)
    {
        return $query->where('processing_status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('processing_status', 'pending');
    }

    public function scopeFailed($query)
    {
        return $query->where('processing_status', 'failed');
    }

    public function markAsProcessing()
    {
        $result = $this->update([
            'processing_status' => 'processing',
            'processing_error' => null
        ]);
        
        \Log::info("Document status updated to processing", [
            'document_id' => $this->id,
            'processing_status' => $this->processing_status
        ]);
        
        return $result;
    }

    public function markAsCompleted(array $nlpData)
    {
        $result = $this->update([
            'processing_status' => 'completed',
            'extracted_text' => $nlpData['extracted_text'] ?? null,
            'summary' => $nlpData['summary'] ?? null,
            'nlp_metadata' => $nlpData['metadata'] ?? null,
            'medical_entities' => $nlpData['medical_entities'] ?? null,
            'processed_at' => time(),
            'processing_error' => null
        ]);
        
        \Log::info("Document marked as completed", [
            'document_id' => $this->id,
            'processing_status' => $this->processing_status,
            'processed_at' => $this->processed_at
        ]);
        
        return $result;
    }

    public function markAsFailed(string $error)
    {
        $result = $this->update([
            'processing_status' => 'failed',
            'processing_error' => $error,
            'processed_at' => time()
        ]);
        
        \Log::info("Document marked as failed", [
            'document_id' => $this->id,
            'processing_status' => $this->processing_status,
            'error' => $error
        ]);
        
        return $result;
    }

    public function canBeProcessed(): bool
    {
        if (!$this->file_path) {
            return false;
        }

        $supportedMimeTypes = [
            'application/pdf',
            'text/plain',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'image/jpeg',
            'image/png',
            'image/tiff'
        ];

        return in_array($this->mime_type, $supportedMimeTypes);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getFilePath()
    {
        return $this->file_path;
    }

    public function getMedicalRecordId()
    {
        return $this->medical_record_id;
    }

    public function getDocumentType()
    {
        return $this->document_type;
    }

    public function getCreatedBy()
    {
        return $this->created_by;
    }

    public function getDepartmentId()
    {
        return $this->department_id;
    }

    public function getOriginalName()
    {
        return $this->original_name;
    }

    public function getMimeType()
    {
        return $this->mime_type;
    }

    public function getExtractedText()
    {
        return $this->extracted_text;
    }

    public function getSummary()
    {
        return $this->summary;
    }

    public function getProcessingStatus()
    {
        return $this->processing_status ?? 'pending';
    }

    public function getProcessingError()
    {
        return $this->processing_error;
    }

    public function getProcessedAt()
    {
        return $this->processed_at;
    }

    public function getNlpMetadata()
    {
        return $this->nlp_metadata;
    }

    public function getMedicalEntities()
    {
        return $this->medical_entities;
    }
        protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}