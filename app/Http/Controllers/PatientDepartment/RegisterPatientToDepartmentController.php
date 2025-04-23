<?php

namespace App\Http\Controllers\PatientDepartment;

use App\Http\Controllers\Controller;
use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RegisterPatientToDepartmentController extends Controller
{
    public function __construct(private readonly DepartmentPatientRepositoryInterface $service)
    {}

    public function __invoke(int $patientId, int $departmentId): JsonResponse
    {
        try {
            $result = $this->service->registerPatientToDepartment($patientId, $departmentId);
            
            return ApiResponseClass::sendResponse($result,trans('messages.patient.department.registered'),Response::HTTP_OK,true);
        }catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.model_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e,$e->getMessage());
        }
    }
}