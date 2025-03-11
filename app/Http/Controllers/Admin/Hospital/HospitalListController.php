<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\HospitalListRequest;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Hospital;
use App\Repositories\Admin\HospitalRepository;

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

            $hospitals = $this->hospitalService->getAllPaginated($filters, $perPage);

            return ApiResponseClass::sendResponse($hospitals, trans('messages.admin.hospital_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
