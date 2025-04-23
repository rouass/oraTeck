<?php

namespace App\Http\Controllers\Prescription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\CreatePrescriptionRequest;
use App\Interfaces\PrescriptionRepositoryInterface;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class CreatePrescriptionController extends Controller
{
    public function __construct(private readonly PrescriptionRepositoryInterface $prescriptionRepository)
    {}
    
    public function __invoke(CreatePrescriptionRequest $request): JsonResponse
    {
        try {
            $data = $this->getPrescriptionData($request);
            
            $prescription = $this->prescriptionRepository->create($data['patient_id'],$data['doctor_id'],$data['instructions'],$data['start_date'],$data['end_date'],$data['medications']);
            
            return ApiResponseClass::sendResponse($prescription,trans('messages.admin.prescription_created'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
    protected function getPrescriptionData(CreatePrescriptionRequest $request): array
    {
        return [
            'patient_id' => $request->input('patient_id'),
            'doctor_id' => $request->input('doctor_id'),
            'instructions' => $request->input('instructions'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'medications' => $request->input('medications'),
        ];
    }
}