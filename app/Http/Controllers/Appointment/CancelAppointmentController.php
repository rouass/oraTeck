<?php

namespace App\Http\Controllers\Appointment;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class CancelAppointmentController extends Controller {

    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}
    
    public function __invoke($id) {
        try {
            $departmentId = (int)request()->attributes->get('department_id');
            
            $assistant = getAuthenticatedUser('api')->assistant;
            $assistantId = $assistant ? $assistant->id : null;
            
            if (!$assistantId) {
                throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
            }
            
            $result = $this->appointmentService->cancelAppointment((int)$id,$departmentId,$assistantId);
            
            return ApiResponseClass::sendResponse($result,trans('messages.appointment.cancel_success'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),$e->getCode() ?: Response::HTTP_BAD_REQUEST,false);
        }
    }
}    