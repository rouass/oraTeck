<?php

namespace App\Repositories\MedicalRecord;

use App\Interfaces\MedicalRecord\MedicalRecordAccessInterface;
use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use App\Models\MedicalRecord;
use App\Models\Document;
use App\Models\Patient;

class MedicalRecordAccessRepository implements MedicalRecordAccessInterface 
{
    private $doctorPatientRepository;
    
    public function __construct(DoctorPatientRepositoryInterface $doctorPatientRepository)
    {
        $this->doctorPatientRepository = $doctorPatientRepository;
    }
    
    public function canAccessMedicalRecord(int $userId, int $medicalRecordId, string $userType): bool
    {
        $medicalRecord = MedicalRecord::find($medicalRecordId);
        if (!$medicalRecord) {
            return false;
        }
        
        if ($userType === 'doctor') {
            return $this->doctorPatientRepository->isDoctorAssignedToPatient(
                $medicalRecord->patient_id,
                $userId
            );
        } elseif ($userType === 'patient') {
            return $medicalRecord->patient_id === $userId;
        }
        
        return false;
    }
    
    public function canAccessDocument(int $userId, int $documentId, string $userType): bool
    {
        $document = Document::find($documentId);
        if (!$document) {
            return false;
        }
        
        $medicalRecord = MedicalRecord::find($document->medical_record_id);
        if (!$medicalRecord) {
            return false;
        }
        
        if ($userType === 'doctor') {
            return $this->doctorPatientRepository->isDoctorAssignedToPatient(
                $medicalRecord->patient_id,
                $userId
            );
        } elseif ($userType === 'patient') {
            return $medicalRecord->patient_id === $userId;
        }
        
        return false;
    }
    
    public function canAccessPatient(int $patientId, int $userId, string $userType): bool
    {
        if ($userType === 'doctor') {
            return $this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $userId);
        } elseif ($userType === 'patient') {
            return $patientId == $userId;
        }
        
        return false;
    }
    
    public function getMedicalRecord(int $patientId, ?int $userId, string $userType): ?object
    {
        $patient = Patient::find($patientId);
        if (!$patient) {
            return null;
        }
        
        if ($userType === 'doctor' && $userId) {
            $canAccess = $this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $userId);
            if (!$canAccess) {
                return null;
            }
        }
        elseif ($userType === 'patient' && $userId) {
            if ($patientId !== $userId) {
                return null;
            }
        }
        
        return MedicalRecord::with(['createdByDoctor.user', 'lastUpdatedByDoctor.user'])
            ->where('patient_id', $patientId)
            ->first();
    }
}