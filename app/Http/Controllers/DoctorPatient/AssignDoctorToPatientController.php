<?php

namespace App\Http\Controllers\DoctorPatient;

use App\Http\Requests\DoctorPatient\AssignDoctorToPatientRequest;
use App\Services\DoctorPatientService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class AssignDoctorToPatientController {
    public function __construct(private readonly DoctorPatientService $doctorPatientService)
    {}
    
    public function __invoke(AssignDoctorToPatientRequest $request, string $patientId, string $doctorId): JsonResponse {
        try {
            $data = $this->getInputData($request);
            
            $result = $this->doctorPatientService->assignDoctorToPatient($patientId, $doctorId, $data['is_active']);
            
            if (!isset($result['data']) || !isset($result['message'])) {
                return ApiResponseClass::sendResponse(null, trans('messages.doctor_assignment_failed'), Response::HTTP_INTERNAL_SERVER_ERROR, false);
            }
            
            return ApiResponseClass::sendResponse($result['data'],trans($result['message']),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_NOT_FOUND,false);
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse(null,trans('messages.doctor_assignment_failed'),Response::HTTP_BAD_REQUEST,false);
        }
    }
    
    protected function getInputData(AssignDoctorToPatientRequest $request): array
    {
        return $data = [
            'is_active' => $request->input('is_active', true),
        ];
    }
}