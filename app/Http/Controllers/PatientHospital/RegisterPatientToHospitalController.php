<?php

namespace App\Http\Controllers\PatientHospital;

use App\Services\PatientHospitalRegistrationService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class RegisterPatientToHospitalController
{
    public function __construct(private readonly PatientHospitalRegistrationService $service)
    {}

    public function __invoke(int $patientId, int $hospitalId): JsonResponse
    {
        try {
            $result = $this->service->registerPatientToHospital($patientId, $hospitalId);
            
            return ApiResponseClass::sendResponse($result,trans('messages.patient.hospital.registered'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}