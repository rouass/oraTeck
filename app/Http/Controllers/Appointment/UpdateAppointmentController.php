<?php

namespace App\Http\Controllers\Appointment;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use App\Http\Requests\Appointment\UpdateAppointmentRequest;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
class UpdateAppointmentController extends Controller
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}

    public function __invoke(UpdateAppointmentRequest $request, $id)
    {
        try {
            $departmentId = (int) $request->attributes->get('department_id');

            $assistant = getAuthenticatedUser('api')->assistant;
            $assistantId = $assistant ? $assistant->id : null;

            if (!$assistantId) {
                throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
            }

            $data = $this->getUpdateData($request);

            $appointment = $this->appointmentService->updateAppointment((int) $id,$departmentId,$data['doctor_id'],$data['date_hour'],$data['reason'],$data['notes'],$data['status'],$assistantId);

            return ApiResponseClass::sendResponse($appointment,trans('messages.appointment.update_success'),Response::HTTP_OK,true);

        } catch (\Exception $e) {
            log::error($e);
            return ApiResponseClass::sendResponse(null,$e->getMessage(),$e->getCode() ?: Response::HTTP_BAD_REQUEST,false);
        }
    }

    protected function getUpdateData(UpdateAppointmentRequest $request): array
    {
        return [
            'doctor_id' => $request->input('doctor_id'),
            'date_hour' => $request->input('date_hour'),
            'reason'    => $request->input('reason'),
            'notes'     => $request->input('notes'),
            'status'    => $request->input('status'),
        ];
    }
}
