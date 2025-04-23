<?php

namespace App\Http\Controllers\Patient;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\RegisterPatientRequest;
use Illuminate\Http\JsonResponse;
use App\Services\PatientService;
use App\Classes\ApiResponseClass;

class RegisterPatientController extends Controller
{
    public function __construct(private readonly PatientService $service)
    {}

    public function __invoke(RegisterPatientRequest $request): JsonResponse
    {
        try{
        $validatedData = $request->validated();
        
        $patient = $this->service->createPatient($validatedData);
        
        return ApiResponseClass::sendResponse($patient,trans('messages.patient.list'),Response::HTTP_OK,true);
        
        }catch (\Exception $e) {
        return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }   
    }    
}