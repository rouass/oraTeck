<?php

namespace App\Http\Controllers\Medication;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Services\MedicationService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SearchMedicationController extends Controller
{
    public function __construct(private readonly MedicationService $medicationService)
    {}

    public function __invoke(Request $request)
    {
        try {
            $query = $request->query('name');

            $medications = $this->medicationService->searchMedications($query);
            $results = $this->medicationService->formatMedicationsForSearch($medications);
            
            return ApiResponseClass::sendResponse($results,trans('messages.medication.search_success'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}