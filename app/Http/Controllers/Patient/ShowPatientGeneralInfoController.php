<?php

namespace App\Http\Controllers\Patient;

use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\PatientRepositoryInterface;

class ShowPatientGeneralInfoController
{
    public function __construct(private readonly PatientRepositoryInterface $service)
    {}

    public function __invoke(int $patientId): JsonResponse
    {
        try {
            $patientInfo = $this->service->getGeneralInfoById($patientId);

            if (!$patientInfo) {
                return ApiResponseClass::sendResponse(null, trans('messages.patient_not_found'), Response::HTTP_NOT_FOUND, false);
            }

            return ApiResponseClass::sendResponse($patientInfo, trans('messages.patient_general_info_retrieved'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
