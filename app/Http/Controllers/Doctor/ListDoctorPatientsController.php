<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\ListPatientsRequest;
use App\Interfaces\Doctor\DoctorPatientServiceInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ListDoctorPatientsController extends Controller 
{
    public function __construct(private readonly DoctorPatientServiceInterface $doctorPatientService)
    {}
    
    public function __invoke(ListPatientsRequest $request): JsonResponse
    {
        try {
            $doctorId=getAuthenticatedUser('api')->doctor->id ;
            $filters = $this->getFilters($request);
            
            $patients = $this->doctorPatientService->listDoctorPatients($doctorId,$filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);
            
            return ApiResponseClass::sendResponse($patients, trans('messages.patient.patients_list'), Response::HTTP_OK, true);
            
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
    protected function getFilters(ListPatientsRequest $request): array
    {
        return [
            'search' => $request->input('search'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
            'page' => $request->input('page', config('constants.page_default')),
            'sort_field' => $request->input('sort_field', config('constants.patient_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}