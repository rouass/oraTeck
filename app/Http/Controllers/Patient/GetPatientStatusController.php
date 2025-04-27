<?php

namespace App\Http\Controllers\Patient;

use App\Classes\ApiResponseClass;
use App\Services\Patient\PatientStatusService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetPatientStatusController extends Controller
{
    public function __construct(private readonly PatientStatusService $patientStatusService)
    {}

    public function __invoke(string $id): JsonResponse
    {
        try {
            $status = $this->patientStatusService->getPatientStatus($id);
            
            return ApiResponseClass::sendResponse($status,trans('messages.patient.status_retrieved'),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.patient.not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}