<?php

namespace App\Http\Controllers\Appointment;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GetDepartmentAppointmentsController extends Controller
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}

    public function __invoke(Request $request, $id)
    {
        try {
            $departmentId = (int) $id;
            $assistantDepartmentId = (int) $request->attributes->get('department_id');

            if ($departmentId <= 0 || $assistantDepartmentId <= 0) {
                return ApiResponseClass::sendResponse(null,trans('messages.appointment.department_required'),Response::HTTP_BAD_REQUEST,false);
            }

            if ($departmentId !== $assistantDepartmentId) {
                return ApiResponseClass::sendResponse(null,trans('messages.appointment.invalid_department'),Response::HTTP_FORBIDDEN,false);
            }

            $filters = $this->getFilters($request);

            $appointments = $this->appointmentService->getDepartmentAppointments($departmentId, $filters);

            return ApiResponseClass::sendResponse($appointments,trans('messages.appointment.list_success'),Response::HTTP_OK,true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(Request $request): array
    {
        return [
            'search'   => $request->input('search'),
            'date'     => $request->input('date'),
            'doctor_id'=> $request->input('doctor_id'),
            'status'   => $request->input('status'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
        ];
    }
}
