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
            $filters = $this->extractFilters($request);
            $hospitals = $this->hospitalRepositoryInterface->getAllPaginated(
                $filters, $filters['perPage'], $filters['page'], $filters['sortField'], $filters['sortDirection']
            );
            
            return ApiResponseClass::sendResponse($hospitals, trans('messages.admin.hospital_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function extractFilters(ListHospitalRequest $request): array
    {
        return [
            'search'  => $request->input('search'),
            'name'    => $request->input('name'),
            'address' => $request->input('address'),
            'email'   => $request->input('email'),
            'filters'=> $request->only('search'),
            'perPage'=> $request->input('per_page', config('constants.hospital_per_page_default')),
            'page'=> $request->input('page', config('constants.hospital_page_default')),
            'sortField'=> $request->input('sort_field'),
            'sortDirection'=> $request->input('sort_direction', config('constants.hospital_sort_directions[0]'))
        ];
    }
}