<?php

namespace App\Http\Controllers\Patient;

use App\Classes\ApiResponseClass;
use App\Services\Patient\PatientProfileService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Http\Middleware\DepartmentRestrictionMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetPatientProfileController extends Controller
{
    public function __construct(private readonly PatientProfileService $patientProfileService)
    {}

    public function __invoke(string $id): JsonResponse
    {
        try {
            $profile = $this->patientProfileService->getPatientProfile($id);
            
            return ApiResponseClass::sendResponse($profile,trans('messages.patient.profile_retrieved'),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.patient.not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}