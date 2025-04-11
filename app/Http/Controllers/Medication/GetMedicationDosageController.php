<?php

namespace App\Http\Controllers\Medication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medication\MedicationDosageRequest;
use App\Services\MedicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class GetMedicationDosageController extends Controller
{
    public function __construct(
        private readonly MedicationService $medicationService
    ) {}
    
    public function __invoke(MedicationDosageRequest $request, $id): JsonResponse
    {
        $dosageOptions = $this->medicationService->getMedicationDosageOptions($id);
        
        return response()->json([
            'data' => $dosageOptions,
            'message' => 'Medication dosage options retrieved successfully',
            'status' => 'success'
        ], Response::HTTP_OK);
    }
}