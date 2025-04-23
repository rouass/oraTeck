<?php

namespace App\Http\Controllers\Patient;

use App\Interfaces\PatientRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ShowPatientHospitalRegistrationsController
{
    public function __construct(private readonly PatientRepositoryInterface $service)
    {
    }

    public function __invoke(int $patientId): JsonResponse
    {
        try {
            $registrationsInfo = $this->service->getHospitalRegistrationsById($patientId);

            if (!$registrationsInfo) {
                return ApiResponseClass::sendResponse(null, trans('messages.patient_not_found'), Response::HTTP_NOT_FOUND, false);
            }

            return ApiResponseClass::sendResponse($registrationsInfo, trans('messages.patient_registrations_retrieved'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}