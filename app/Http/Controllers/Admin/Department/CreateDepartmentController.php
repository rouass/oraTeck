<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Requests\Admin\Department\CreateDepartmentRequest;
use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class CreateDepartmentController
{
    public function __construct(private readonly DepartmentRepositoryInterface $departmentRepositoryInterface)
    {
    }

    public function __invoke(CreateDepartmentRequest $request): JsonResponse
    {
        try {
            $data = $this->getDepartmentData($request);
            $department = $this->departmentRepositoryInterface->createDepartment(
                $data['name'], 
                $data['block_id'],
                $data['number_of_beds'],
                $data['number_of_rooms']
            );

            return ApiResponseClass::sendResponse($department, trans('messages.admin.department_created'), Response::HTTP_CREATED, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getDepartmentData(CreateDepartmentRequest $request): array
    {
        return [
            'name' => $request->input('name'),
            'block_id' => $request->input('block_id'),
            'number_of_beds' => $request->input('number_of_beds'),
            'number_of_rooms' => $request->input('number_of_rooms'),
        ];
    }
}