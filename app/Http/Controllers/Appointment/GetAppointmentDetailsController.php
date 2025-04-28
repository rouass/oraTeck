<?php

namespace App\Http\Controllers\Appointment;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GetAppointmentDetailsController extends Controller {
    
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}
    
    public function __invoke(Request $request, $id)
    {
        try {
            $departmentId = (int) $request->attributes->get('department_id');
            
            if ($departmentId <= 0) {
                throw new \Exception(trans('messages.appointment.department_required'),Response::HTTP_BAD_REQUEST);
            }
            
            $appointment = $this->appointmentService->getAppointmentById((int) $id, $departmentId);
            
            return ApiResponseClass::sendResponse($appointment,trans('messages.appointment.get_success'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_BAD_REQUEST,false);
        }
    }
}