<?php

namespace App\Http\Controllers\PatientHospital;

use App\Services\PatientHospitalRegistrationService;
use App\Services\PatientDepartmentService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\RegisterToHospitalRequest;
use Illuminate\Support\Facades\Auth;

class RegisterPatientToHospitalController extends Controller
{
    public function __construct(
        private readonly PatientHospitalRegistrationService $service,
        private readonly PatientDepartmentService $departmentService
    ) {}

    public function __invoke(RegisterToHospitalRequest $request): JsonResponse
    {
        try {
            $patientId = $request->input('patient_id');
            $hospitalId = $request->input('hospital_id');
            $accessKey = $request->input('access_key');
            
            $result = $this->service->registerPatientToHospital($patientId, $hospitalId, $accessKey);
            
            $assistant = Auth::user();
            $departmentId = $assistant->department_id;
            
            if ($departmentId) {
                try {
                    $departmentResult = $this->departmentService->registerPatientToDepartment(
                        $patientId, 
                        $departmentId, 
                        $accessKey
                    );
                    
                    $result['department_registration'] = [
                        'status' => 'success',
                        'department_id' => $departmentId
                    ];
                } catch (\Exception $deptException) {
                    \Log::warning('Failed to register patient to department: ' . $deptException->getMessage(), [
                        'patient_id' => $patientId,
                        'department_id' => $departmentId,
                        'exception' => $deptException
                    ]);
                    
                    $result['department_registration'] = [
                        'status' => 'failed',
                        'message' => $deptException->getMessage()
                    ];
                }
            }
            
            return ApiResponseClass::sendResponse(
                $result,
                trans('messages.patient.hospital.registered'),
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
} 