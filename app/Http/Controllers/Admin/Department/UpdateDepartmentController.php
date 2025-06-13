<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Requests\Admin\Department\UpdateDepartmentRequest;
use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateDepartmentController
{
    public function __construct(private readonly DepartmentRepositoryInterface $departmentRepositoryInterface)
    {
    }

    public function __invoke(UpdateDepartmentRequest $request, $id): JsonResponse
    {
        try {
            $data = $this->getDepartmentUpdateData($request);
            $department = $this->departmentRepositoryInterface->updateDepartment(
                $id,  
                $data['name'], 
                $data['block_id'],
                $data['number_of_beds'],
                $data['number_of_rooms']
            );

            return ApiResponseClass::sendResponse($department, trans('messages.admin.department_updated'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.department_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
        
    protected function getDepartmentUpdateData(UpdateDepartmentRequest $request): array
    {
        return [
            'name' => $request->input('name'),
            'block_id' => $request->input('block_id'),
            'number_of_beds' => $request->input('number_of_beds'),
            'number_of_rooms' => $request->input('number_of_rooms'),
        ];
    }
}