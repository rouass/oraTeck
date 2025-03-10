<?php

namespace App\Http\Controllers\Admin\Hospital;

use  App\Http\Requests\Admin\Hospital\HospitalUpdateRequest;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class HospitalUpdateController
{
    protected $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke(HospitalUpdateRequest $request, $id): JsonResponse
    {
        try {
            $hospital = $this->hospitalService->updateHospital($id, $request->validated());
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_updated'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }
    
}