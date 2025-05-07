<?php

namespace App\Http\Controllers\Medication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medication\MedicationDosageRequest;
use App\Services\MedicationService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class GetMedicationDosageController extends Controller
{
    public function __construct(private readonly MedicationService $medicationService)
    {}

    public function __invoke(MedicationDosageRequest $request, $id): JsonResponse
    {
        try {
            $dosageOptions = $this->medicationService->getMedicationDosageOptions($id);

            return ApiResponseClass::sendResponse($dosageOptions,trans('messages.medication.dosage_retrieved'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'));
        }
    }
}

