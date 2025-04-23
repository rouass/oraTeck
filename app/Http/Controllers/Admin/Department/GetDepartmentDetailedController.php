<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Controllers\Controller;
use App\Services\Admin\DepartmentService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class GetDepartmentDetailedController extends Controller
{
    public function __construct(private readonly DepartmentService $departmentService)
    {
    }

    public function __invoke(int $id): JsonResponse
    {
        try {
            $department = $this->departmentService->getDepartmentDetails($id);
            $responseData = $this->formatDepartmentDetails($department);

            return ApiResponseClass::sendResponse($responseData,trans('messages.admin.department_detail'),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::throwError($e,trans('messages.admin.department_not_found'),Response::HTTP_NOT_FOUND);
        } catch (Exception $e) {
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'),Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    private function formatDepartmentDetails($department): array
    {
        return [
            'id' => $department->id,
            'name' => $department->name,
            'block' => [
                'id'   => $department->block->id,
                'name' => $department->block->name,
            ],
            'hospital' => [
                'id'      => $department->block->hospital->id,
                'name'    => $department->block->hospital->name,
                'address' => $department->block->hospital->address,
                'email'   => $department->block->hospital->email,
            ]
        ];
    }
}
