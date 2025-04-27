<?php

namespace App\Http\Controllers\PatientHospital;

use App\Services\PatientHospitalRegistrationService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\RegisterToHospitalRequest;

class RegisterPatientToHospitalController extends Controller
{
    public function __construct(private readonly PatientHospitalRegistrationService $service)
    {}

    public function __invoke(RegisterToHospitalRequest $request): JsonResponse
    {
        try {
            $patientId = $request->input('patient_id');
            $hospitalId = $request->input('hospital_id');
            $accessKey = $request->input('access_key');
            
            $result = $this->service->registerPatientToHospital($patientId, $hospitalId, $accessKey);
            
            return ApiResponseClass::sendResponse($result,trans('messages.patient.hospital.registered'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
}