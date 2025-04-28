<?php

namespace App\Http\Controllers\Department;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PatientDepartmentService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class GetDepartmentPatientsController extends Controller
{
    public function __construct(private readonly PatientDepartmentService $service)
    {}
    
    public function __invoke(Request $request, $id): JsonResponse
    {
        try {
            $departmentId = $id; 
            $userDepartmentId = $request->attributes->get('department_id');
            
            if ($departmentId != $userDepartmentId) {
                return ApiResponseClass::sendResponse(null, trans('messages.department.unauthorized'),Response::HTTP_FORBIDDEN,false);
            }
            
            $patients = $this->service->getDepartmentPatients($departmentId);
            
            return ApiResponseClass::sendResponse($patients,trans('messages.department.patients_success'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
}