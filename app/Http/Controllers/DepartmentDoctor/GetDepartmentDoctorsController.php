<?php

namespace App\Http\Controllers\DepartmentDoctor;

use App\Http\Requests\DepartmentDoctor\ListDepartmentDoctorsRequest;
use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use App\Models\User;

class GetDepartmentDoctorsController {
    public function __construct(private readonly DoctorDepartmentRepositoryInterface $repository)
    {}

    public function __invoke(ListDepartmentDoctorsRequest $request): JsonResponse
    {
        try {
            $filters = $this->getFilters($request);
            $user = getAuthenticatedUser('api');
            
            if ($user->role === User::ROLE_ASSISTANT) {
                $userDepartmentId = $request->attributes->get('department_id');
                
                if ($filters['department_id'] != $userDepartmentId) {
                    return ApiResponseClass::sendResponse(null, trans('messages.department.unauthorized'),Response::HTTP_FORBIDDEN,false);
                }
            }
            
            $doctors = $this->repository->getDepartmentDoctors($filters['department_id'],$filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction'],$filters['is_active']);
            
            return ApiResponseClass::sendResponse($doctors,trans('messages.department.doctors_list'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListDepartmentDoctorsRequest $request): array
    {
        return [
            'department_id' => $request->departmentId,
            'search' => $request->input('search'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
            'page' => $request->input('page', config('constants.page_default')),
            'sort_field' => $request->input('sort_field', config('constants.doctor_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
            'is_active' => $request->input('is_active')
        ];
    }
}