<?php

namespace App\Http\Controllers\Prescription;

use App\Http\Requests\Admin\AddMedicationToPrescriptionRequest;
use App\Interfaces\Admin\PrescriptionServiceInterface;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class AddMedicationToPrescriptionController
{
    public function __construct(private readonly PrescriptionServiceInterface $prescriptionService)
    {}

    public function __invoke(AddMedicationToPrescriptionRequest $request): JsonResponse
    {
        try {
            $data =$this->extractMedicationData($request);
            $result = $this->prescriptionService->addMedicationToPrescription($data['prescriptionId'],$data['medicationId'],$data['dosage'],$data['frequency'],$data['duration']);

            return ApiResponseClass::sendResponse($result,trans('messages.admin.medication_added_to_prescription'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function extractMedicationData(AddMedicationToPrescriptionRequest $request): array
    {
        return [
            'prescription_id' => $request->input('prescription_id'),
            'medication_id'   => $request->input('medication_id'),
            'dosage'          => $request->input('dosage'),
            'frequency'       => $request->input('frequency'),
            'duration'        => $request->input('duration'),
        ];
    }
}
