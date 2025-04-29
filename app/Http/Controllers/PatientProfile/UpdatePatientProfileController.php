<?php

namespace App\Http\Controllers\PatientProfile;

use App\Services\Patient\PatientUpdateService;
use App\Http\Requests\Patient\UpdatePatientRequest;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdatePatientProfileController
{
    public function __construct(private readonly PatientUpdateService $patientUpdateService)
    {}

    public function __invoke(UpdatePatientRequest $request): JsonResponse
    {
        try {
            $patient = getAuthenticatedUser('api')->patient;

            $data = $this->getUpdateData($request);

            $updatedProfile = $this->patientUpdateService->updatePatient($patient->id,$data['first_name'],$data['last_name'],$data['email'],$data['date_of_birth'],$data['phone_number'],$data['gender'],$data['blood_group'],$data['emergency_contact_name'],$data['emergency_contact_phone']);

            return ApiResponseClass::sendResponse($updatedProfile, trans('messages.patient.update_success'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.patient.not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getUpdateData(UpdatePatientRequest $request): array
    {
        return [
            'first_name'              => $request->input('first_name'),
            'last_name'               => $request->input('last_name'),
            'email'                   => $request->input('email'),
            'date_of_birth'           => $request->input('date_of_birth'),
            'phone_number'            => $request->input('phone_number'),
            'gender'                  => $request->input('gender'),
            'blood_group'             => $request->input('blood_group'),
            'emergency_contact_name'  => $request->input('emergency_contact_name'),
            'emergency_contact_phone' => $request->input('emergency_contact_phone'),
        ];
    }
}
