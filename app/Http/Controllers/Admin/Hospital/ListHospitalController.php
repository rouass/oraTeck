<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\ListHospitalRequest;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Hospital;
use App\Repositories\Admin\HospitalRepository;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class ListHospitalController
{

    public function __construct(private readonly HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
    }

    public function __invoke(ListHospitalRequest $request): JsonResponse
    {
        try {
            $perPage = (int) $request->input('per_page', config('constants.hospital_per_page_default')); 
            $hospitals = $this->hospitalRepositoryInterface->getAllPaginated($perPage);

            return ApiResponseClass::sendResponse($hospitals, trans('messages.admin.hospital_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}