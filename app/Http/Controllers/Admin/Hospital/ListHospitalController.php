<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\ListHospitalRequest;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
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
            $filters = $this->extractFilters($request);
            $hospitals = $this->hospitalRepositoryInterface->getAllPaginated($filters['search'], $filters['per_page'], $filters['page'], $filters['sort_field'], $filters['sort_direction']);

            return ApiResponseClass::sendResponse($hospitals, trans('messages.admin.hospital_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function extractFilters(ListHospitalRequest $request): array
    {
        return [
            'search'         => $request->input('search'),
            'per_page'       => $request->input('per_page', config('constants.per_page_default')),
            'page'           => $request->input('page', config('constants.page_default')),
            'sort_field'     => $request->input('sort_field',config('constants.hospital_sort_fields.3')),
            'sort_direction' => $request->input('sort_direction', config('constants.hospital_sort_directions.0')),
        ];
    }
}