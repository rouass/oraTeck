<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Interfaces\Doctor\PatientMedicalRecordServiceInterface;
use App\Http\Requests\Doctor\ListDocumentsRequest;
use App\Http\Resources\DocumentResource;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class LisDocumenttController extends Controller
{
    public function __construct(private readonly PatientMedicalRecordServiceInterface $medicalRecordService)
    {}

    public function __invoke(int $patientId, ListDocumentsRequest $request): JsonResponse
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;

            $filters = $this->getFilters($request);

            $result = $this->medicalRecordService->getDocuments($patientId,$doctorId,$filters['document_type'],$filters['per_page']);

            return ApiResponseClass::sendResponse(DocumentResource::collection($result['data']),$result['message'],Response::HTTP_OK,true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListDocumentsRequest $request): array
    {
        return [
            'document_type' => $request->input('document_type'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
        ];
    }
}
