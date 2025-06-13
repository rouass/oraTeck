<?php

namespace App\Http\Controllers\Document;

use App\Http\Requests\Document\UploadDocumentRequest;
use App\Classes\ApiResponseClass;
use App\Services\DocumentProcessor;
use App\Services\Document\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class UploadMedicalRecordDocumentController
{
    public function __construct(
        private readonly DocumentService $documentService,
        private readonly DocumentProcessor $processor
    ) {}

    public function __invoke(UploadDocumentRequest $request, int $patientId): JsonResponse
    {
        try {
            $doctor = getAuthenticatedUser('api')->doctor;
            $createdBy = $doctor->id;
            
            $medicalRecordId = $this->documentService->getMedicalRecordIdByPatientId($patientId);

            $data = $this->prepareDocumentData($request, $createdBy, $patientId);

            $document = $this->documentService->uploadDocument($medicalRecordId,$data['title'],$data['document_type'],$data['created_by'],null,$data['content'],$data['diagnostic'],$data['report_period'],$data['consultation_date'],$data['report_patient_id'],$data['exam_type'],$data['exam_result'],$data['exam_notes'],$data['exam_performed_at'],$data['exam_patient_id'],$data['document_file']);


            $processingResult = $this->processor->processAllPendingDocuments($medicalRecordId);
            $statusResult = $this->processor->getProcessingStatus($medicalRecordId);


            $responseData = [
                'document' => $document->fresh(['report', 'exam']),
                'processing_status' => $statusResult['data'] ?? null,
            ];

            if ($processingResult['success']) {
                $responseData['processing_results'] = $processingResult['data']['processing_results'] ?? null;
                $responseData['medical_record_summary'] = $processingResult['data']['medical_record_summary'] ?? null;
                
                return ApiResponseClass::sendResponse($responseData,trans('messages.document_uploaded_processed_successfully'),Response::HTTP_CREATED,true);
            } else {
                $responseData['processing_results'] = $processingResult['data'] ?? null;
                $responseData['processing_error'] = $processingResult['error'] ?? null;
                
                return ApiResponseClass::sendResponse($responseData,trans('messages.document_uploaded_processing_failed'),Response::HTTP_CREATED,false);
            }

        } catch (\Exception $e) {
           
            return ApiResponseClass::throwError($e, trans('messages.document_upload_failed'));
        }
    }

    private function prepareDocumentData(UploadDocumentRequest $request, int $createdBy, int $patientId): array
    {
        return [
            'title' => $request->input('title'),
            'document_type' => $request->input('document_type'),
            'created_by' => $createdBy,
            'content' => $request->input('content', ''),
            'diagnostic' => $request->input('diagnostic', ''),
            'report_period' => $request->input('report.period'),
            'consultation_date' => $request->input('consultation_date'),
            'report_patient_id' => $patientId,
            'exam_type' => $request->input('exam.type', ''),
            'exam_result' => $request->input('exam.result', ''),
            'exam_notes' => $request->input('exam.notes', ''),
            'exam_performed_at' => $request->input('exam.performed_at'),
            'exam_patient_id' => $patientId,
            'document_file' => $request->file('document'),
        ];
    }
}
