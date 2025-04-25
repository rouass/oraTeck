<?php

namespace App\Services;

use App\Interfaces\Doctor\PatientMedicalRecordRepositoryInterface;
use App\Interfaces\Doctor\PatientMedicalRecordServiceInterface;
use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;

class PatientMedicalRecordService implements PatientMedicalRecordServiceInterface
{
    public function __construct(private readonly PatientMedicalRecordRepositoryInterface $medicalRecordRepository,private readonly DoctorPatientRepositoryInterface $doctorPatientRepository)
    {}
    
    public function getMedicalRecord(int $patientId, int $doctorId): array
    {
        if (!$this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $doctorId)) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_record'));
        }
        
        $medicalRecord = $this->medicalRecordRepository->getMedicalRecord($patientId, $doctorId);
        
        if (!$medicalRecord) {
            throw new ModelNotFoundException(trans('messages.medical_record_not_found'));
        }
        
        return [
            'data' => $medicalRecord,
            'message' => trans('messages.medical_record_retrieved')
        ];
    }
    
    public function getDocuments(int $patientId, int $doctorId, ?string $documentType = null, int $perPage = 15): array
    {
        if (!$this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $doctorId)) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_documents'));
        }
        
        $patient = $this->doctorPatientRepository->findPatient($patientId);
        if (!$patient) {
            throw new ModelNotFoundException(trans('messages.patient_not_found'));
        }
        
        if (!$patient->medical_record_id) {
            throw new ModelNotFoundException(trans('messages.medical_record_not_found'));
        }
        
        $documents = $this->medicalRecordRepository->getDocuments($patient->medical_record_id, $documentType, $perPage);
        
        return [
            'data' => $documents,
            'message' => trans('messages.documents_retrieved')
        ];
    }
    
    public function getDocument(int $documentId, int $doctorId): array
    {
        $canAccess = $this->medicalRecordRepository->canDoctorAccessDocument($doctorId, $documentId);
        
        if (!$canAccess) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_document'));
        }
        
        $document = $this->medicalRecordRepository->getDocument($documentId);
        
        if (!$document) {
            throw new ModelNotFoundException(trans('messages.document_not_found'));
        }
        
        return ['data' => $document,'message' => trans('messages.document_retrieved')];
    }
}