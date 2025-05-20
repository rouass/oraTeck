<?php

namespace App\Http\Controllers\Appointment;

use App\Interfaces\Appointment\AppointmentServiceInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class PatientAppointmentsController
{
    public function __construct(
        private readonly AppointmentServiceInterface $appointmentService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $patient = getAuthenticatedUser('api')->patient;

            if (! $patient) {
                return ApiResponseClass::sendResponse(null,trans('messages.patient.not_found'),Response::HTTP_NOT_FOUND,false);
            }

            $filters = $this->getFilters($request);

            $appointments = $this->appointmentService->getPatientAppointments($patient->id,$filters['date_start'],  $filters['date_end'],    $filters['status'],      $filters['per_page'],    $filters['page']         );

            return ApiResponseClass::sendResponse($appointments,trans('messages.appointment.list_success'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            log::error($e);
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'));
        }
    }

    protected function getFilters(Request $request): array
    {
        return [
            'status'     => $request->input('status'),
            'date_start' => $request->input('date_start'),
            'date_end'   => $request->input('date_end'),
            'per_page'   => $request->input('per_page'),
            'page'       => $request->input('page'),
        ];
    }
}
