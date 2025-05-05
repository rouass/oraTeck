<?php

namespace App\Http\Controllers\Department;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Services\PatientDepartmentService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class GetAssistantDepartmentController extends Controller {
    public function __construct(
        private readonly PatientDepartmentService $service,
    ) {}
    
    public function __invoke(Request $request): JsonResponse 
    {
        try {
            $assistant = getAuthenticatedUser('api')->assistant;
            $departmentId = $assistant->department_id;
            
            $department = $this->service->getDepartmentDetails($departmentId);
            
            return ApiResponseClass::sendResponse($department, trans('messages.department.details_success'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
}