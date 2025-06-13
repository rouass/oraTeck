<?php

namespace App\Repositories\Document;

use App\Interfaces\Document\DocumentRepositoryInterface;
use App\Models\Document;
use App\Models\MedicalRecord;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Services\AccessLogService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DocumentRepository implements DocumentRepositoryInterface
{
    protected $document;
    protected $medicalRecord;
    protected $patient;
    protected $accessLogService;
    
    public function __construct(
        Document $document, 
        MedicalRecord $medicalRecord,
        Patient $patient,
        AccessLogService $accessLogService
    ) {
        $this->document = $document;
        $this->medicalRecord = $medicalRecord;
        $this->accessLogService = $accessLogService;
        $this->patient = $patient;

    }
    
    public function store(array $data)
    {
        return $this->document->create($data);
    }

    public function getMedicalRecordById(int $patientId)
    {
        return $this->patient->findOrFail($patientId)->getMedicalRecordId();
        log::error( $this->patient->findOrFail($patientId)->getMedicalRecordId());
    }

    public function getById(int $id)
    {
        $document = $this->document->with(['exam', 'report'])->findOrFail($id);
        
        $this->logDocumentAccess($document->id);
        
        return $document;
    }
    
    public function getByMedicalRecordId(int $medicalRecordId, ?string $documentType = null, int $perPage = 15)
    {
        $query = $this->document->where('medical_record_id', $medicalRecordId);
        
        if ($documentType) {
            $query->where('type', $documentType);
        }
        
        $documents = $query->paginate($perPage);
        
        if ($documents->count() > 0) {
            $this->logMedicalRecordAccess($medicalRecordId);
        }
        
        return $documents;
    }
    
    public function getMedicalRecordByPatientId(int $patientId)
    {
        return $this->medicalRecord->where('patient_id', $patientId)->firstOrFail();
    }

    public function logDocumentAccess(int $documentId, ?int $userId = null, ?string $userType = null): void
    {
        try {
            $document = $this->document->findOrFail($documentId);
            $medicalRecord = $this->medicalRecord->findOrFail($document->medical_record_id);
            $patientId = $medicalRecord->patient_id;
            
            if (!$userId) {
                $user = getAuthenticatedUser('api');
                if (!$user) {
                    return;
                }
                $userId = $user->id;
            }
            
            $doctorId = null;
            $departmentId = null;
            $hospitalId = null;
            
            if ($userType === 'doctor' || !$userType) {
                $doctor = Doctor::where('user_id', $userId)->first();
                if ($doctor) {
                    $doctorId = $doctor->id;
                    $departmentId = $doctor->department_id;
                    $hospitalId = $doctor->hospital_id;
                    $userType = 'doctor';
                }
            }
            
            $this->accessLogService->log('view','document', $documentId, [
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'department_id' => $departmentId,
                'hospital_id' => $hospitalId,
            ]);
            
        } catch (\Exception $e) {
            Log::error( $e);
        }
    }

    public function logMedicalRecordAccess(int $medicalRecordId): void
    {
        try {
            $medicalRecord = $this->medicalRecord->findOrFail($medicalRecordId);
            $patientId = $medicalRecord->patient_id;
            
            $user = getAuthenticatedUser('api');

            if (!$user) {
                return;
            }
            
            $doctor = Doctor::where('user_id', $user->id)->first();
            $doctorId = $doctor ? $doctor->id : null;
            $departmentId = $doctor ? $doctor->department_id : null;
            $hospitalId = $doctor ? $doctor->hospital_id : null;
            $userType = $doctor ? 'doctor' : null;
            
            $this->accessLogService->log('view', 'medicalRecrd', $medicalRecordId, [
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'department_id' => $departmentId,
                'hospital_id' => $hospitalId,
            ]);
            
        } catch (\Exception $e) {
            Log::error( $e);
        }
    }
    
    public function logAccess(int $documentId, int $userId, string $userType = null): void
    {
        $this->logDocumentAccess($documentId, $userId, $userType);
    }
}