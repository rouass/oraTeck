<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\HospitalUpdateRequest;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class HospitalUpdateController
{
    protected $baseService;

    public function __construct(BaseService $baseService)
    {
        $this->baseService = $baseService;
    }

    public function __invoke(HospitalUpdateRequest $request, $id): JsonResponse
    {
        try {
            $hospital = $this->baseService->update($id, $request->validated());
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_updated'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }
}