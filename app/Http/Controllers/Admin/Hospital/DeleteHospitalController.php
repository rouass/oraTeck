<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Controllers\Controller;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Models\Hospital;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class DeleteHospitalController extends Controller
{
    private HospitalService $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke(int $hospitalId): JsonResponse
    {
        try {
        $data= $this->hospitalService->removeHospital($hospitalId);
        return ApiResponseClass::sendResponse($data, trans('messages.admin.hospital_deleted'), Response::HTTP_OK, true);
        } catch (\Exception $ex) {
            return ApiResponseClass::throwError($ex,trans('messages.error_occurred'));
        }
    }
}