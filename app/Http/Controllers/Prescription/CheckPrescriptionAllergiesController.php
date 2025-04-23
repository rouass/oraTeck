<?php

namespace App\Http\Controllers\Prescription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CheckPrescriptionAllergiesRequest;
use App\Interfaces\Admin\AllergyCheckServiceInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CheckPrescriptionAllergiesController extends Controller
{
    public function __construct(private readonly AllergyCheckServiceInterface $allergyService)
    {}

    public function __invoke(CheckPrescriptionAllergiesRequest $request): JsonResponse
    {
        try {
            $data = $this->extractInputs($request);

            $result = $this->allergyService->checkMedicationAllergies($data['patientId'], data['medicationIds']);

            return ApiResponseClass::sendResponse($result,$result['has_conflicts']? trans('messages.admin.allergy_conflicts_detected'): trans('messages.admin.no_allergy_conflicts'),Response::HTTP_OK,true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    private function extractInputs(CheckPrescriptionAllergiesRequest $request): array
    {
        return [
            $request->input('patient_id'),
            $request->input('medication_ids'),
        ];
    }
}
