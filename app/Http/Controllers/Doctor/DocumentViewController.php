<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Interfaces\Doctor\PatientMedicalRecordServiceInterface;
use App\Http\Resources\DocumentDetailResource;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ViewDocumentController extends Controller
{
    public function __construct(
        private readonly PatientMedicalRecordServiceInterface $medicalRecordService
    ) {}

    public function __invoke(int $documentId): JsonResponse
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;

            $result = $this->medicalRecordService->getDocument($documentId, $doctorId);

            return ApiResponseClass::sendResponse(new DocumentDetailResource($result['data']),$result['message'],Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
