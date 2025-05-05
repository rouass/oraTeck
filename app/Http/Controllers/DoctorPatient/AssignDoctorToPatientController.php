<?php

namespace App\Http\Controllers\DoctorPatient;

use App\Http\Requests\DoctorPatient\AssignDoctorToPatientRequest;
use App\Services\DoctorPatientService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Support\Facades\Log;

class AssignDoctorToPatientController {
    public function __construct(private readonly DoctorPatientService $doctorPatientService)
    {
    }
    
    public function __invoke(AssignDoctorToPatientRequest $request, string $patientId, string $doctorId): JsonResponse
    {
        try {
            $data = $this->getInputData($request);
            
            $result = $this->doctorPatientService->assignDoctorToPatient($patientId, $doctorId, $data['is_active']);
            
            if (!isset($result['data']) || !isset($result['message'])) {
                Log::warning('Doctor patient service returned invalid result structure', ['result' => $result]);
                return ApiResponseClass::sendResponse(
                    null, 
                    trans('messages.doctor_assignment_failed'),
                    Response::HTTP_BAD_REQUEST,
                    false
                );
            }
            
            return ApiResponseClass::sendResponse(
                $result['data'],
                trans($result['message']),
                Response::HTTP_OK,
                true
            );
        } catch (ModelNotFoundException $e) {
            Log::error('Model not found when assigning doctor to patient: ' . $e->getMessage());
            return ApiResponseClass::sendResponse(
                null,
                $e->getMessage(),
                Response::HTTP_NOT_FOUND,
                false
            );
        } catch (Exception $e) {
            Log::error('Error assigning doctor to patient: ' . $e->getMessage(), [
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'trace' => $e->getTraceAsString()
            ]);
            return ApiResponseClass::sendResponse(
                null,
                trans('messages.doctor_assignment_failed'),
                Response::HTTP_BAD_REQUEST,
                false
            );
        }
    }
    
    protected function getInputData(AssignDoctorToPatientRequest $request): array
    {
        return [
            'is_active' => $request->input('is_active', true),
        ];
    }
}