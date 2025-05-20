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
use Illuminate\Support\Facades\Log;

class RegisterPatientToHospitalController extends Controller {
    public function __construct(
        private readonly PatientHospitalRegistrationService $service,
        private readonly PatientDepartmentService $departmentService
    ) {}
    
    public function __invoke(RegisterToHospitalRequest $request): JsonResponse
    {
        try {
            $patientId = $request->input('patient_id');
            $accessKey = $request->input('access_key');
            $assistant = getAuthenticatedUser('api')->assistant;
            $departmentId = $assistant->department_id;
            
            $departmentDetails = $this->departmentService->getDepartmentDetails($departmentId);
            $hospitalId = $departmentDetails->block->hospital_id;
            
            $result = $this->service->registerPatientToHospital($patientId, $hospitalId, $accessKey);
            
            if ($departmentId) {
                    $departmentResult = $this->departmentService->registerPatientToDepartment($patientId, $departmentId, $accessKey);
                    
                    $result['department_registration'] = [
                        'status' => 'success',
                        'department_id' => $departmentId
                    ];
                }
            
            return ApiResponseClass::sendResponse($result,trans('messages.patient.hospital.registered'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
}