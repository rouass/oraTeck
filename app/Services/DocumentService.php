<?php


namespace App\Services\Document;

use App\Interfaces\Document\DocumentServiceInterface;
use App\Interfaces\Document\DocumentRepositoryInterface;
use App\Interfaces\MedicalRecord\MedicalRecordAccessInterface;
use App\Models\Patient;
use App\Models\Document;
use App\Models\Report;
use App\Models\Exam;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\MedicalRecord;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentService implements DocumentServiceInterface 
{
    private $documentRepository;
    private $medicalRecordAccess;

    public function __construct(DocumentRepositoryInterface $documentRepository, MedicalRecordAccessInterface $medicalRecordAccess)
    {
        $this->documentRepository = $documentRepository;
        $this->medicalRecordAccess = $medicalRecordAccess;
    }

    public function getMedicalRecordIdByPatientId(int $patientId): int
    {
        $medicalRecordId = $this->documentRepository->getMedicalRecordById($patientId);
        return $medicalRecordId;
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

    public function uploadDocument(int $medicalRecordId,string $title,string $documentType,int $createdBy,?int $departmentId = null,?string $content = null,?string $diagnostic = null,?string $reportPeriod = null,?string $consultationDate = null,?int $reportPatientId = null,?string $examType = null,?string $examResult = null,?string $examNotes = null,?string $examPerformedAt = null,?int $examPatientId = null,$file = null): Document
    {
        return DB::transaction(function () use (
            $medicalRecordId, $title, $documentType, $createdBy, $departmentId, 
            $content, $diagnostic, $reportPeriod, $consultationDate, $reportPatientId, 
            $examType, $examResult, $examNotes, $examPerformedAt, $examPatientId, $file
        ) {
            try {
                $medicalRecord = MedicalRecord::findOrFail($medicalRecordId);
                $patientId = $medicalRecord->patient_id;

                $filePath = null;
                $originalName = null;
                $mimeType = null;

                if ($file) {
                    $filePath = $file->store('private/documents/' . $medicalRecordId, 'local');
                    $originalName = $file->getClientOriginalName();
                    $mimeType = $file->getMimeType();
                }

                $documentData = [
                    'title' => $title,
                    'medical_record_id' => $medicalRecordId,
                    'document_type' => $documentType,
                    'created_by' => $createdBy,
                    'department_id' => $departmentId,
                    'file_path' => $filePath,
                    'original_name' => $originalName,
                    'mime_type' => $mimeType,
                    'processing_status' => 'pending', 
                ];

                $document = $this->documentRepository->store($documentData);

                if ($documentType === 'report') {
                    $reportData = [
                        'document_id' => $document->id,
                        'content' => $content,
                        'diagnostic' => $diagnostic,
                        'period' => $reportPeriod,
                        'consultation_date' => $consultationDate ? strtotime($consultationDate) : Carbon::now()->timestamp,
                        'patient_id' => $reportPatientId ?? $patientId,
                        'doctor_id' => $createdBy,
                        'department_id' => $departmentId
                    ];
                    
                    $report = Report::create(array_filter($reportData));
                    
                } elseif ($documentType === 'exam') {
                    $examData = [
                        'document_id' => $document->id,
                        'type' => $examType,
                        'result' => $examResult,
                        'notes' => $examNotes,
                        'performed_at' => $examPerformedAt,
                        'doctor_id' => $createdBy,
                        'patient_id' => $examPatientId ?? $patientId
                    ];
                    
                    $exam = Exam::create(array_filter($examData));
                }

                return $document;

            } catch (\Exception $e) {
                throw $e;
            }
        });
    }
}
