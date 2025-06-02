<?php

namespace App\Http\Controllers\Document;

use App\Http\Requests\Document\UploadDocumentRequest;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use App\Services\Document\DocumentService;
use Illuminate\Support\Facades\Log;

class UploadMedicalRecordDocumentController 
{
    public function __construct(private readonly DocumentService $documentService)
    {}

public function __invoke(UploadDocumentRequest $request, int $medicalRecordId): JsonResponse 
{
    try {
        $createdBy = getAuthenticatedUser('api')->doctor->id;
        $patientId = $this->documentService->getPatientIdByMedicalRecordId($medicalRecordId);

        $data = $this->getInputData($request, $createdBy, $patientId);

        $document = $this->documentService->uploadDocument($medicalRecordId,$data['title'],$data['document_type'],$data['created_by'],null,$data['content'],$data['diagnostic'],$data['report_period'],$data['consultation_date'],$data['report_patient_id'],$data['exam_type'],$data['exam_result'],$data['exam_notes'],$data['exam_performed_at'],$data['exam_patient_id'],$data['document_file']);

        return ApiResponseClass::sendResponse($document,trans('messages.document.uploaded'),Response::HTTP_CREATED,true);
    } catch (\Exception $e) {
        Log::error($e);
        return ApiResponseClass::throwError($e, trans('messages.document.upload_failed'));
    }
}



protected function getInputData(UploadDocumentRequest $request, int $createdBy, int $patientId): array {
    return [
        'title'                => $request->input('title'),
        'document_type'        => $request->input('document_type'),
        'created_by'           => $createdBy,
        'department_id'        => null,
        'content'              => $request->input('content'),
        'diagnostic'           => $request->input('diagnostic'),
        'report_period'        => $request->input('report_period'),
        'consultation_date'    => $request->input('consultation_date'),
        'report_patient_id'    => $patientId,
        'exam_type'            => $request->input('exam_type'),
        'exam_result'          => $request->input('exam_result'), 
        'exam_notes'           => $request->input('exam_notes'),
        'exam_performed_at'    => $request->input('exam_performed_at'), 
        'exam_patient_id'      => $patientId,
        'document_file'        => $request->file('document'),
    ];
}
}