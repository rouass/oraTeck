<?php

namespace App\Http\Controllers\Admin\Hospital;

use  App\Http\Requests\Admin\Hospital\HospitalCreateRequest;
use App\Services\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class HospitalCreateController
{
    protected $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke(HospitalCreateRequest $request): JsonResponse
    {
        try {
            $hospital = $this->hospitalService->createHospital($request->validated());
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_created'), Response::HTTP_CREATED, true);
        } catch (\Exception $e) {
            return ApiResponseClass::rollback($e, trans('messages.error_occurred'));
        }
    }
}
