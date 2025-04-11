<?php
namespace App\Http\Controllers\DepartmentDoctor;

use App\Services\DoctorDepartmentService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RemoveDoctorFromDepartmentController
{
    public function __construct(private readonly DoctorDepartmentService $service)
    {}

    public function __invoke(string $doctorId, string $departmentId): JsonResponse
    {
        try {
            $result = $this->service->removeDoctorFromDepartment($doctorId, $departmentId);
            
            return ApiResponseClass::sendResponse($result, trans('messages.department.doctor_removed'), Response::HTTP_OK, true);
        }catch (ModelNotFoundException $e) {
            return ApiResponseClass::throwError($e, trans('messages.department.doctor_not_found'), Response::HTTP_NOT_FOUND);
        }catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}