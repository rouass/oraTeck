<?php

namespace App\Http\Controllers\PatientProfile;

use App\Services\Patient\PatientProfileService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetPatientProfileController
{
    public function __construct(private readonly PatientProfileService $patientProfileService)
    {}

    public function __invoke(): JsonResponse
    {
        try {
            $patientId = getAuthenticatedUser('api')->patient->id;

            $profile = $this->patientProfileService->getPatientProfile($patientId);

            return ApiResponseClass::sendResponse($profile, trans('messages.patient.profile_success'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.patient.not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
