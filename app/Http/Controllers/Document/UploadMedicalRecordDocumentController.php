<?php

namespace App\Http\Controllers\Document;

use App\Http\Requests\Document\UploadDocumentRequest;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use App\Services\DocumentService;

class UploadMedicalRecordDocumentController
{
    public function __construct(private readonly DocumentService $documentService)
    {}

    public function __invoke(UploadDocumentRequest $request, $recordId): JsonResponse
    {
        try {
            $data = $this->getInputData($request);

            $document = $this->documentService->uploadDocument($recordId,$data,$request->file('document'));

            return ApiResponseClass::sendResponse($document,trans('messages.document.uploaded'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.document.upload_failed'));
        }
    }

    protected function getInputData(UploadDocumentRequest $request): array
    {
        return [
            'title'            => $request->input('title'),
            'document_type'    => $request->input('document_type'),
            'created_by'       => $request->input('created_by'),
            'department_id'    => $request->input('department_id'),

            'content'                  => $request->input('content'),
            'diagnostic'              => $request->input('diagnostic'),
            'report_period'           => $request->input('report.period'),
            'consultation_date'       => $request->input('report.consultation_date'),
            'report_patient_id'       => $request->input('report.patient_id'),

            'exam_type'               => $request->input('exam.type'),
            'exam_result'             => $request->input('exam.result'),
            'exam_notes'              => $request->input('exam.notes'),
            'exam_performed_at'       => $request->input('exam.performed_at'),
            'exam_patient_id'         => $request->input('exam.patient_id'),
        ];
    }
}
