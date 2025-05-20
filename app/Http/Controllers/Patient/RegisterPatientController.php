<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\RegisterPatientRequest;
use App\Services\PatientService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RegisterPatientController extends Controller
{
    public function __construct(private readonly PatientService $patientService)
    {}

    public function __invoke(RegisterPatientRequest $request): JsonResponse
    {
        try {
            $assistant  = getAuthenticatedUser('api')->assistant;
            $department = $assistant->department;
            $hospital   = $department->block->hospital;

            $data = $this->getPatientInputData($request);

            $patient = $this->patientService->createPatient(
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['date_of_birth'],
                $data['phone_number'],
                $data['gender'],
                $data['blood_group'],
                $data['emergency_contact_name'],
                $data['emergency_contact_phone'],
                $hospital->id,
                $department->id,
                $assistant->id,
                $data['cin']
            );

            return ApiResponseClass::sendResponse(
                $patient,
                trans('messages.patient.registered'),
                Response::HTTP_CREATED,
                true
            );
        } catch (\Throwable $e) {
            log::error($e);
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'));
        }
    }

    protected function getPatientInputData(RegisterPatientRequest $request): array
    {
        return [
            'first_name'              => $request->input('first_name'),
            'last_name'               => $request->input('last_name'),
            'email'                   => $request->input('email'),
            'date_of_birth'           => $request->input('date_of_birth'),
            'phone_number'            => $request->input('phone_number'),
            'gender'                  => $request->input('gender') ?? null,
            'blood_group'             => $request->input('blood_group') ?? null,
            'emergency_contact_name'  => $request->input('emergency_contact_name') ?? null,
            'emergency_contact_phone' => $request->input('emergency_contact_phone') ?? null,
            'cin'                     => $request->input('cin'),
        ];
    }
}