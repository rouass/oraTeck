<?php 
namespace App\Http\Controllers\Appointment;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class GetDoctorAvailableSlotsController extends Controller 
{
    public function __construct(private readonly AppointmentServiceInterface $appointmentService)
    {}
    
    public function __invoke(Request $request, $doctorId)
    {
        try {
            $departmentId = (int) $request->attributes->get('department_id');
            
            if ($departmentId <= 0) {
                throw new \Exception(trans('messages.appointment.department_required'), Response::HTTP_BAD_REQUEST);
            }
            
            $date = $request->query('date', Carbon::today()->format('Y-m-d'));
            
            $availableSlots = $this->appointmentService->getDoctorAvailableSlots(
                (int) $doctorId,
                $date,
                $departmentId
            );
            
            return ApiResponseClass::sendResponse(
                $availableSlots,
                trans('messages.appointment.slots_retrieved'),
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse(
                null,
                $e->getMessage(),
                $e->getCode() ?: Response::HTTP_BAD_REQUEST,
                false
            );
        }
    }
}