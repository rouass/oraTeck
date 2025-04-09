<?php

namespace App\Http\Controllers\Allergy;

use App\Http\Controllers\Controller;
use App\Interfaces\AllergyCheckServiceInterface;
use  App\Http\Requests\Allergy\CheckAllergyRequest;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class CheckAllergyController extends Controller
{
    public function __construct(private readonly AllergyCheckServiceInterface $allergyCheckService)
    {}
    
    public function __invoke(CheckAllergyRequest $request)
    {
        try {
            $data = $this->extractRequestData($request);
            $result = $this->allergyCheckService->checkMedicationAllergies($data['patient_id'],$data['medication_ids']);

            return ApiResponseClass::sendResponse($result,$result['has_conflicts'],Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    private function extractRequestData(CheckAllergyRequest $request): array
    {
        return [
            'patient_id' => $request->input('patient_id'),
            'medication_ids' => $request->input('medication_ids')
        ];
    }
}