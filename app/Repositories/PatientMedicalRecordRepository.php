<?php

namespace App\Repositories;

use App\Interfaces\Doctor\PatientMedicalRecordRepositoryInterface;
use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use App\Models\MedicalRecord;
use App\Models\Document;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Support\Facades\DB;

class PatientMedicalRecordRepository implements PatientMedicalRecordRepositoryInterface
{
    public function __construct(private readonly DoctorPatientRepositoryInterface $doctorPatientRepository)
    {}
    
    public function getMedicalRecord(int $patientId, int $doctorId): ?MedicalRecord
    {
        if (!$this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $doctorId)) {
            return null;
        }
        
        $patient = Patient::find($patientId);
        if (!$patient) {
            return null;
        }
        
        return MedicalRecord::with(['createdByDoctor.user', 'lastUpdatedByDoctor.user'])
            ->where('patient_id', $patientId)
            ->first();
    }
    
    public function getDocuments(int $medicalRecordId, ?string $documentType = null, int $perPage = 15)
    {
        $query = Document::where('medical_record_id', $medicalRecordId)
            ->with(['report', 'exam', 'createdByUser.user', 'department']);
        
        if ($documentType) {
            $query->where('document_type', $documentType);
        }
        
        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }
    
    public function getDocument(int $documentId): ?Document
    {
        return Document::with(['report', 'exam', 'createdByUser.user', 'department'])
            ->find($documentId);
    }
    
    public function canDoctorAccessDocument(int $doctorId, int $documentId): bool
    {
        $document = Document::find($documentId);
        if (!$document) {
            return false;
        }
        
        $medicalRecord = MedicalRecord::find($document->medical_record_id);
        if (!$medicalRecord) {
            return false;
        }
        
        return $this->doctorPatientRepository->isDoctorAssignedToPatient(
            $medicalRecord->patient_id,
            $doctorId
        );
    }
    
    public function canDoctorAccessMedicalRecord(int $doctorId, int $medicalRecordId): bool
    {
        $medicalRecord = MedicalRecord::find($medicalRecordId);
        if (!$medicalRecord) {
            return false;
        }
        
        return $this->doctorPatientRepository->isDoctorAssignedToPatient(
            $medicalRecord->patient_id,
            $doctorId
        );
    }
}