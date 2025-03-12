<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Requests\Admin\Department\ListDepartmentRequest;
use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ListDepartmentController
{
    public function __construct(private readonly DepartmentRepositoryInterface $departmentRepositoryInterface)
    {
    }

    protected function getFilters(ListDepartmentRequest $request): array
    {
        return [
            'name'     => $request->input('name'),
            'block_id' => $request->input('block_id'),
            'per_page' => $request->input('per_page', config('constants.department_per_page_default', 10)),
        ];
    }

    public function __invoke(ListDepartmentRequest $request): JsonResponse
    {
        try {
            $filters = $this->getFilters($request);
            $departments = $this->departmentRepositoryInterface->getAllDepartments($filters, $filters['per_page']);
            return ApiResponseClass::sendResponse($departments, trans('messages.admin.department_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}