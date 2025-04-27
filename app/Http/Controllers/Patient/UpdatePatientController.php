<?php

namespace App\Http\Controllers\Patient;

use App\Classes\ApiResponseClass;
use App\Http\Requests\Patient\UpdatePatientRequest;
use App\Services\Patient\PatientUpdateService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Http\Middleware\DepartmentRestrictionMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdatePatientController extends Controller
{
    public function __construct(private readonly PatientUpdateService $patientUpdateService)
    {}
    
    public function __invoke(UpdatePatientRequest $request, string $id): JsonResponse
    {
        try {
            $patientData = $this->verifyInputs($request);
            
            $patient = $this->patientUpdateService->updatePatient($id,$patientData['first_name'] ,$patientData['last_name'] ,$patientData['email'] ,$patientData['date_of_birth'] ,$patientData['phone_number'] ,$patientData['gender'] ,$patientData['blood_group'] ,$patientData['emergency_contact_name'] ,$patientData['emergency_contact_phone'] );
            
            return ApiResponseClass::sendResponse($patient,trans('messages.patient.updated'),Response::HTTP_OK,true);
            
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.patient.not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    private function verifyInputs(UpdatePatientRequest $request): array
    {
        $patientData = [];
        
            $patientData['first_name'] = $request->input('first_name');
            $patientData['last_name'] = $request->input('last_name');
            $patientData['email'] = $request->input('email');
            $patientData['date_of_birth'] = $request->input('date_of_birth');
            $patientData['phone_number'] = $request->input('phone_number');
            $patientData['gender'] = $request->input('gender');
            $patientData['blood_group'] = $request->input('blood_group');
            $patientData['emergency_contact_name'] = $request->input('emergency_contact_name');
            $patientData['emergency_contact_phone'] = $request->input('emergency_contact_phone');
        
        return $patientData;
    }
}