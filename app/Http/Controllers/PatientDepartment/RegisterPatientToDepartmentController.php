<?php

namespace App\Http\Controllers\PatientDepartment;

use App\Classes\ApiResponseClass;
use App\Services\PatientDepartmentService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\RegisterToDepartmentRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RegisterPatientToDepartmentController extends Controller
{
    public function __construct(private readonly PatientDepartmentService $service)
    {}

    public function __invoke(RegisterToDepartmentRequest $request): JsonResponse
    {
        try {
            $patientId = $request->input('patient_id');
            $departmentId = getAuthenticatedUser('api')->assistant->department_id;
            $accessKey = $request->input('access_key');
            
            $result = $this->service->registerPatientToDepartment($patientId, $departmentId, $accessKey);
            
            return ApiResponseClass::sendResponse($result,trans('messages.patient.department.registered'),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.model_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
}