<?php

namespace App\Http\Controllers\Admin\Department;

use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class ShowDepartmentController
{
    public function __construct(private readonly DepartmentRepositoryInterface $departmentRepositoryInterface)
    {
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $department = $this->departmentRepositoryInterface->getDepartmentById($id);
            return ApiResponseClass::sendResponse($department, trans('messages.admin.department_retrieved'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}