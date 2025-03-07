<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\HospitalListRequest;
use App\Services\HospitalService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class HospitalListController
{
    protected $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke(HospitalListRequest $request): JsonResponse
    {
        try {
            $filters = $request->validated();
            $perPage = $filters['per_page'] ?? 10;
            $hospitals = $this->hospitalService->getAllHospitals($filters, $perPage);
            return ApiResponseClass::sendResponse($hospitals, trans('messages.admin.hospital_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
        return ApiResponseClass::rollback($e, trans('messages.error_occurred'));
        }
    }
}