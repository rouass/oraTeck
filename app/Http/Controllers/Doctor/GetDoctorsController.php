<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Requests\Doctor\ListDoctorsRequest;
use App\Services\DoctorService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class GetDoctorsController
{
    public function __construct(private readonly DoctorService $service)
    {}

    public function __invoke(ListDoctorsRequest $request): JsonResponse
    {
        try {
            $filters = $this->getFilters($request);
            $doctors = $this->service->getAllDoctors($filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);
            
            return ApiResponseClass::sendResponse($doctors, trans('messages.doctor.doctors_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListDoctorsRequest $request): array
    {
        return [
            'search' => $request->input('search'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
            'page' => $request->input('page', config('constants.page_default')),
            'sort_field' => $request->input('sort_field', config('constants.doctor_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}