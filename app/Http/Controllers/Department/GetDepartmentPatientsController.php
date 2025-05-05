<?php

namespace App\Http\Controllers\Department;

use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use App\Services\PatientDepartmentService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class GetDepartmentPatientsController  {
    public function __construct(
        private readonly PatientDepartmentService $service,
    ) {}
    
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $assistant = getAuthenticatedUser('api')->assistant;
            $departmentId = $assistant->department_id;
            
            if (!$departmentId) {
                return ApiResponseClass::sendResponse(null, trans('messages.department.unauthorized'), Response::HTTP_FORBIDDEN, false);
            }
            
            $filters = $this->getFilters($request);
            
            $patients = $this->service->getDepartmentPatients($departmentId,$filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);
            
            return ApiResponseClass::sendResponse($patients, trans('messages.department.patients_success'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
    
    protected function getFilters(Request $request): array
    {
        return [
            'search'         => $request->input('search'),
            'per_page'       => $request->input('per_page', config('constants.per_page_default')),
            'page'           => $request->input('page', config('constants.page_default')),
            'sort_field'     => $request->input('sort_field', config('constants.patient_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}