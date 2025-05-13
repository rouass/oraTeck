<?php

namespace App\Repositories\Document;

use App\Interfaces\Document\DocumentRepositoryInterface;
use App\Models\Document;
use App\Models\MedicalRecord;
use Illuminate\Support\Facades\Log;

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
    public function getMedicalRecordById(int $medicalRecordId)
    {
        return $this->medicalRecord->findOrFail($medicalRecordId);
    }
    public function getById(int $id)
    {
        return $this->document->with(['exam', 'report'])->findOrFail($id);
    }
    
    public function getByMedicalRecordId(int $medicalRecordId, ?string $documentType = null, int $perPage = 15)
    {
        $query = $this->document->where('medical_record_id', $medicalRecordId);
        
        if ($documentType) {
            $query->where('type', $documentType);
        }
        
        return $query->paginate($perPage);
    }
    
    public function getMedicalRecordByPatientId(int $patientId)
    {
        return $this->medicalRecord->where('patient_id', $patientId)->firstOrFail();
    }
    
    public function logAccess(int $documentId, int $userId): void
    {
        $document = $this->document->findOrFail($documentId);
        $user = app()->make(\App\Models\User::class)->where('id', function($query) use ($userId) {
            $query->select('user_id')
                ->from('doctors')
                ->where('id', $userId)
                ->union(function($query) use ($userId) {
                    $query->select('user_id')
                        ->from('patients')
                        ->where('id', $userId);
                });
        })->first();
        
        if (!$user) {
            log:error($user);
            return; 
        }
        
        $document->accessLogs()->create([
            'user_id' => $user->id,
            'action' => 'view',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'resource_id' => $documentId,
            'resource_type' => get_class($document)
        ]);
    }
}