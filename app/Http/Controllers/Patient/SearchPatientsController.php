<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\SearchPatientsRequest;
use App\Classes\ApiResponseClass;
use App\Services\Patient\PatientSearchService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SearchPatientsController extends Controller {
    public function __construct(private readonly PatientSearchService $patientSearchService)
    {}
     
    public function __invoke(SearchPatientsRequest $request): JsonResponse
    {
        try {
            $search = $request->input('search');
            $filters = $this->getFilters($request);
             
            $departmentId = getAuthenticatedUser('api')->assistant->department_id;
             
            $patients = $this->patientSearchService->searchPatients($search,$departmentId,$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);
             
            return ApiResponseClass::sendResponse($patients,trans('messages.patient.search_results'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
     
    protected function getFilters(SearchPatientsRequest $request): array
    {
        return [
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
            'page' => $request->input('page', config('constants.page_default')),
            'sort_field' => $request->input('sort_field', config('constants.patient_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}