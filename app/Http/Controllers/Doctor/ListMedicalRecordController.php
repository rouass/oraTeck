<?php

namespace App\Http\Controllers\Doctor;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Http\Resources\MedicalRecordResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Services\MedicalRecord\MedicalRecordAccessService;


class ListMedicalRecordController extends Controller
{
    public function __construct(private readonly MedicalRecordAccessService $medicalRecordAccessService)
    {}
    public function __invoke(int $patientId): JsonResponse
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;

            $result = $this->medicalRecordAccessService->getMedicalRecord($patientId, $doctorId, 'doctor');

            return ApiResponseClass::sendResponse(new MedicalRecordResource($result['data']),$result['message'],Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
