<?php

namespace App\Http\Controllers\Appointment;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use App\Http\Requests\Appointment\CreateAppointmentRequest;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class CreateAppointmentController extends Controller
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}

    public function __invoke(CreateAppointmentRequest $request)
    {
        try {
            $data = $this->getAppointmentData($request);
            
            
            $assistant = getAuthenticatedUser('api')->assistant;
            log::error($assistant);
            $assistantId = $assistant ? $assistant->id : null;
            $departmentId  = getAuthenticatedUser('api')->assistant->department->id;

            if (!$assistantId) {
                throw new \Exception(trans('messages.appointment.assistant_not_found'), Response::HTTP_BAD_REQUEST);
            }
            
            $appointment = $this->appointmentService->createAppointment(
                $data['patient_id'], 
                $data['doctor_id'],
                $data['date_hour'],
                $data['reason'],
                $data['notes'],
                $data['status'],
                $departmentId,
                $assistantId
            );
            
            return ApiResponseClass::sendResponse(
                $appointment,
                trans('messages.appointment.create_success'),
                Response::HTTP_CREATED,
                true
            );
        } catch (\Exception $e) {
            Log::error($e);  
            return ApiResponseClass::sendResponse(
                null,
                $e->getMessage(),
                $e->getCode() ?: Response::HTTP_BAD_REQUEST,
                false
            );
        }
    }

    protected function getAppointmentData(CreateAppointmentRequest $request): array
    {
        return [
            'patient_id' => (int)$request->input('patient_id'),
            'doctor_id' => (int)$request->input('doctor_id'),
            'date_hour' => $request->input('date_hour'),
            'reason'    => $request->input('reason'),
            'notes'     => $request->input('notes'),
            'status'    => $request->input('status') ?? 'scheduled', 
        ];
    }
}