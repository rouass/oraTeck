<?php

namespace App\Http\Controllers\DepartmentDoctor;

use App\Http\Requests\DepartmentDoctor\ListDoctorDepartmentsRequest;
use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class GetDoctorDepartmentsController {
    public function __construct(private readonly DoctorDepartmentRepositoryInterface $repository)
    {}
    
    public function __invoke(ListDoctorDepartmentsRequest $request): JsonResponse
    {
        try {
            $filters = $this->getFilters($request);
            $departments = $this->repository->getDoctorDepartments($filters['doctor_id'],$filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction'],$filters['is_active']);
                     
            return ApiResponseClass::sendResponse($departments,trans('messages.doctor.departments_list'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
    protected function getFilters(ListDoctorDepartmentsRequest $request): array {
        $filters = [
            'doctor_id' => $request->doctorId,
            'search' => $request->input('search'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
            'page' => $request->input('page', config('constants.page_default')),
            'sort_field' => $request->input('sort_field', config('constants.department_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
            'is_active' => $request->has('is_active') ? (bool)$request->input('is_active') : null,
        ];
        return $filters;
    }
}