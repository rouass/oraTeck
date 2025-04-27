<?php

namespace App\Repositories;

use App\Interfaces\DocumentRepositoryInterface;
use App\Models\Document;
use App\Models\MedicalRecord;

class DocumentRepository implements DocumentRepositoryInterface
{
    protected $document;
    protected $medicalRecord;
    
    public function __construct(Document $document, MedicalRecord $medicalRecord)
    {
        $this->document = $document;
        $this->medicalRecord = $medicalRecord;
    }
    
    public function store(array $data)
    {
        return $this->document->create($data);
    }
    
    public function getById(int $id)
    {
        return $this->document->with(['exam', 'report'])->findOrFail($id);
    }
    
    public function getByMedicalRecordId(int $medicalRecordId)
    {
        return $this->document->where('medical_record_id', $medicalRecordId)->get();
    }
    
    public function getMedicalRecord(int $recordId)
    {
        return $this->medicalRecord->findOrFail($recordId);
    }
    
    public function getMedicalRecordByPatientId(int $patientId)
    {
        return $this->medicalRecord->where('patient_id', $patientId)->firstOrFail();
    }
    
    public function logAccess(int $documentId, int $userId): void
    {
        $document = $this->document->findOrFail($documentId);
        $document->accessLogs()->create(['user_id' => $userId,'action' => 'view','ip_address' => request()->ip(),'user_agent' => request()->userAgent()]);
    }
}