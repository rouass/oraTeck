<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class GetDoctorAppointmentsController extends Controller
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}

    public function __invoke(Request $request)
    {
        try {
            $doctor = getAuthenticatedUser('api')->doctor;
            if (! $doctor?->id) {
                return ApiResponseClass::sendResponse(null,trans('messages.invalid_doctor_account'),Response::HTTP_UNAUTHORIZED,false);
            }
            $doctorId = $doctor->id;

            $filters = $this->getFilters($request);

            $appointments = $this->appointmentService->getDoctorAppointments($doctorId,$filters['date_start'],$filters['date_end'],$filters['status'],$filters['search'],$filters['per_page'],$filters['page']);

            return ApiResponseClass::sendResponse($appointments,trans('messages.appointment.list_success'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(Request $request): array
    {
        return [
            'date_start' => $request->input('date_start'),
            'date_end'   => $request->input('date_end'),
            'status'     => $request->input('status'),
            'search'     => $request->input('search'), 
            'per_page'   => $request->input('per_page', config('constants.per_page_default')),
            'page'       => $request->input('page', config('constants.page_default')),
        ];
    }
}