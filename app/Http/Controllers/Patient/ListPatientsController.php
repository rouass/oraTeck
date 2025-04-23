<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\ListPatientsRequest;
use App\Classes\ApiResponseClass;
use App\Services\PatientService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ListPatientsController extends Controller
{
    public function __construct(private readonly PatientService $service)
    {}
    
    public function __invoke(ListPatientsRequest $request): JsonResponse
    {
        try {
            $filters = $this->extractFilters($request);
            $patients = $this->service->listPatients($filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);
            
            return ApiResponseClass::sendResponse($patients,trans('messages.patient.list', [], 'en'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
    private function extractFilters(ListPatientsRequest $request): array
    {
        return [
            'search' => $request->input('search'),
            'per_page' => (int)$request->input('per_page',  config('constants.per_page_default')),
            'page' => (int)$request->input('page'),
            'sort_field' => $request->input('sort_field', config('constants.patient_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}