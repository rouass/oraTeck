<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Interfaces\Doctor\PatientMedicalRecordServiceInterface;
use App\Http\Resources\MedicalRecordResource;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ListMedicalRecordController extends Controller
{
    public function __construct(private readonly PatientMedicalRecordServiceInterface $medicalRecordService)
    {}

    public function __invoke(int $patientId): JsonResponse
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;

            $result = $this->medicalRecordService->getMedicalRecord($patientId, $doctorId);

            return ApiResponseClass::sendResponse(new MedicalRecordResource($result['data']),$result['message'],Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
