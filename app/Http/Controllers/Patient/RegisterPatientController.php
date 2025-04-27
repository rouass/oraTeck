<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\RegisterPatientRequest;
use Illuminate\Http\JsonResponse;
use App\Services\PatientService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class RegisterPatientController extends Controller
{
    public function __construct(private readonly PatientService $service)
    {}

    public function __invoke(RegisterPatientRequest $request): JsonResponse
    {
        try {
            $validatedData = $request->validated();
            
            if (!isset($validatedData['department_id'])) {
                $validatedData['department_id'] = getAuthenticatedUser('api')->assistant->department_id;
            }
            
            $patient = $this->service->createPatient($validatedData);
            
            return ApiResponseClass::sendResponse($patient,trans('messages.patient.registered'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
