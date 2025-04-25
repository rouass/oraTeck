<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Interfaces\Doctor\DoctorPatientServiceInterface;
use App\Http\Resources\PatientDetailsResource;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpFoundation\Response;

class PatientDetailsController extends Controller
{
    public function __construct(private readonly DoctorPatientServiceInterface $doctorPatientService)
    {}

    public function __invoke(int $patientId): JsonResponse
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;

            if (!$this->doctorPatientService->isDoctorAssignedToPatient($patientId, $doctorId)) {
                throw new AuthorizationException(trans('messages.not_authorized_to_view_patient'));
            }

            $patientDetails = $this->doctorPatientService->getPatientDetails($patientId);

            return ApiResponseClass::sendResponse(new PatientDetailsResource($patientDetails),trans('messages.patient_details_retrieved'),Response::HTTP_OK,true);
        } catch (AuthorizationException $e) {
            return ApiResponseClass::throwError($e, $e->getMessage(), Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
