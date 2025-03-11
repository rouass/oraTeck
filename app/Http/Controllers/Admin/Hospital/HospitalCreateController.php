<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\HospitalCreateRequest;
use App\Services\BaseService;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class HospitalCreateController
{
    protected $hospitalRepositoryInterface;

    public function __construct(HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
        $this->hospitalRepositoryInterface = $hospitalRepositoryInterface;
    }

    public function __invoke(HospitalCreateRequest $request): JsonResponse
    {
        try {
            $hospital = $this->hospitalRepositoryInterface->create($request->validated());
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_created'), Response::HTTP_CREATED, true);
        } catch (ValidationException $e) {
            return ApiResponseClass::sendResponse([$e->errors()], trans('messages.validation_errors'), Response::HTTP_UNPROCESSABLE_ENTITY, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}