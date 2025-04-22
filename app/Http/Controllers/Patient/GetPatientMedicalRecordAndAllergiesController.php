<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Services\PatientService;
use Symfony\Component\HttpFoundation\Response;

class GetPatientMedicalRecordAndAllergiesController extends Controller
{
    public function __construct(private readonly PatientService $service)
    {}

    public function __invoke(string $id)
    {
        try {
            $patient = $this->service->getPatientMedicalRecordAndAllergies($id);
            
            return ApiResponseClass::sendResponse($patient,trans('messages.patient.show'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}