<?php

namespace App\Services\Document;

use App\Interfaces\Document\DocumentServiceInterface;
use App\Interfaces\Document\DocumentRepositoryInterface;
use App\Interfaces\MedicalRecord\MedicalRecordAccessInterface;
use App\Models\Patient;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentService implements DocumentServiceInterface
{
    private $documentRepository;
    private $medicalRecordAccess;
    
    public function __construct(
        DocumentRepositoryInterface $documentRepository,
        MedicalRecordAccessInterface $medicalRecordAccess
    ) {
        $this->documentRepository = $documentRepository;
        $this->medicalRecordAccess = $medicalRecordAccess;
    }
    
    public function getDocuments(int $patientId, int $userId, string $userType, ?string $documentType = null, int $perPage = 15): array
    {
        $hasAccess = $this->medicalRecordAccess->canAccessPatient($patientId, $userId, $userType);
        
        if (!$hasAccess) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_documents'));
        }
        
        $patient = app()->make(Patient::class)->find($patientId);
        
        if (!$patient) {
            throw new ModelNotFoundException(trans('messages.patient_not_found'));
        }
        
        if (!$patient->medical_record_id) {
            throw new ModelNotFoundException(trans('messages.medical_record_not_found'));
        }
        
        $documents = $this->documentRepository->getByMedicalRecordId($patient->medical_record_id, $documentType, $perPage);
        
        return [
            'data' => $documents,
            'message' => trans('messages.documents_retrieved')
        ];
    }
    
    public function getDocument(int $documentId, int $userId, string $userType): array
    {
        $canAccess = $this->medicalRecordAccess->canAccessDocument($userId, $documentId, $userType);
        
        if (!$canAccess) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_document'));
        }
        
        $document = $this->documentRepository->getById($documentId);
        
        $this->documentRepository->logAccess($documentId, $userId);
        
        return [
            'data' => $document,
            'message' => trans('messages.document_retrieved')
        ];
    }
    
    public function streamDocument(int $documentId, int $userId, string $userType)
    {
        $canAccess = $this->medicalRecordAccess->canAccessDocument($userId, $documentId, $userType);
        
        if (!$canAccess) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_document'));
        }
        
        $document = $this->documentRepository->getById($documentId);
        
        $this->documentRepository->logAccess($documentId, $userId);
        
        if (!Storage::exists($document->file_path)) {
            throw new ModelNotFoundException(trans('messages.document_file_not_found'));
        }
        
        return Storage::response($document->file_path, $document->original_name, [
            'Content-Type' => $document->mime_type,
            'Content-Disposition' => 'inline; filename="' . $document->original_name . '"'
        ]);
    }
}