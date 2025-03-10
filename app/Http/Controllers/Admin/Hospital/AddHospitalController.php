<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddHospitalRequest;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class AddHospitalController extends Controller
{
    private HospitalService $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke(AddHospitalRequest $request): JsonResponse
    {
        try {
            $hospital = $this->hospitalService->addHospital($request->validated());
            return ApiResponseClass::sendResponse($hospital, trans('messages.hospital_created'), Response::HTTP_CREATED, true);
        } catch (\Exception $ex) {
            return ApiResponseClass::throwError($ex, trans('messages.error_occurred'));
        }
    }
    
}