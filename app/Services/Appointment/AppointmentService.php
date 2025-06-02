<?php

namespace App\Services\Appointment;

use App\Interfaces\Appointment\AppointmentRepositoryInterface;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
use App\Models\Assistant;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Config;
use App\Services\AccessLogService;
use App\Interfaces\Notification\AppointmentNotificationServiceInterface;

class AppointmentService implements AppointmentServiceInterface 
{
    protected $repository;
    protected $accessLogService;
    public function __construct(
        AppointmentRepositoryInterface $repository,
        AccessLogService $accessLogService,
        AppointmentNotificationServiceInterface $appointmentNotificationService
    ) {
        $this->repository = $repository;
        $this->accessLogService = $accessLogService;
        $this->appointmentNotificationService = $appointmentNotificationService;
    }
    
    public function getDepartmentAppointments(int $departmentId, array $filters = [])
    {
        return $this->repository->getDepartmentAppointments($departmentId, $filters);
    }
    
    public function getAppointmentById(int $id, int $departmentId)
    {
        if (!$this->repository->checkAppointmentBelongsToDepartment($id, $departmentId)) {
            throw new \Exception(trans('messages.appointment.not_in_department'),Response::HTTP_FORBIDDEN);
        }
        
        return $this->repository->getAppointmentById($id);
    }
    
    
    public function createAppointment(int $patientId, int $doctorId, string $dateHour, string $reason, ?string $notes = null, ?string $status = 'scheduled', ?int $departmentId = null, ?int $assistantId = null)
    {
        if (!$assistantId) {
            throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
        }

        $assistant = Assistant::find($assistantId);

        if (!$assistant) {
            throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
        }

        if (!$assistant->department_id) {
            throw new \Exception(trans('messages.appointment.assistant_no_department'),Response::HTTP_BAD_REQUEST);
        }

        if (!$departmentId || $departmentId <= 0) {
            $departmentId = $assistant->department_id;
        }

        if ($departmentId <= 0) {
            throw new \Exception(trans('messages.appointment.invalid_department'),Response::HTTP_BAD_REQUEST);
        }

        if ($assistant->department_id != $departmentId) {
            throw new \Exception(trans('messages.appointment.not_your_department'),Response::HTTP_FORBIDDEN);
        }

        if (!$this->repository->checkDoctorBelongsToDepartment($doctorId, $departmentId)) {
            throw new \Exception(trans('messages.appointment.doctor_not_in_department'),Response::HTTP_FORBIDDEN);
        }

        if (!$this->repository->checkPatientBelongsToDepartment($patientId, $departmentId)) {
            throw new \Exception(trans('messages.appointment.patient_not_in_department'),Response::HTTP_FORBIDDEN);
        }

        $appointmentData = [
            'patient_id' => $patientId,
            'doctor_id' => $doctorId,
            'date_hour' => $dateHour,
            'reason' => $reason,
            'notes' => $notes,
            'status' => $status ?: Config::get('constants.appointments.statuses.scheduled'),
            'department_id' => $departmentId,
            'created_by' => $assistantId,
            'notifications_enabled' => true 

        ];

        $appointment = $this->repository->createAppointment($appointmentData);
        
        $this->accessLogService->log('create', 'appointment', $appointment->id, ['patient_id' => $patientId,    'doctor_id' => $doctorId,'department_id' => $departmentId,'assistant_id' => $assistantId]);
        
        return $appointment;
    }
    
    public function updateAppointment(int $id, int $departmentId, ?int $doctorId = null, ?string $dateHour = null, ?string $reason = null, ?string $notes = null, ?string $status = null, ?int $assistantId = null)
    {
        if (!$assistantId) {
            throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
        }
        
        $assistant = Assistant::find($assistantId);
        
        if (!$assistant) {
            throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
        }
        
        if (!$assistant->department_id) {
            throw new \Exception(trans('messages.appointment.assistant_no_department'),Response::HTTP_BAD_REQUEST);
        }
        
        if ($assistant->department_id != $departmentId) {
            throw new \Exception(trans('messages.appointment.not_your_department'),Response::HTTP_FORBIDDEN);
        }
    
        if (!$this->repository->checkAppointmentBelongsToDepartment($id, $departmentId)) {
            throw new \Exception(trans('messages.appointment.not_in_department'),Response::HTTP_FORBIDDEN);
        }
        
        if ($doctorId !== null) {
            if (!$this->repository->checkDoctorBelongsToDepartment($doctorId, $departmentId)) {
                throw new \Exception(trans('messages.appointment.doctor_not_in_department'),Response::HTTP_FORBIDDEN);
            }
        }
        
        $appointmentData = [];

        $appointmentData['doctor_id'] = $doctorId;
        $appointmentData['date_hour'] = $dateHour;
        $appointmentData['reason'] = $reason;
        $appointmentData['notes'] = $notes;
        $appointmentData['status'] = $status;
    
        return $this->repository->updateAppointment($id, $appointmentData);
    }
    
    public function cancelAppointment(int $id, int $departmentId, ?int $assistantId = null)
    {
        if (!$assistantId) {
            throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
        }
        
        $assistant = Assistant::find($assistantId);
        
        if (!$assistant) {
            throw new \Exception(trans('messages.appointment.assistant_not_found'),Response::HTTP_BAD_REQUEST);
        }
        
        if (!$assistant->department_id) {
            throw new \Exception(trans('messages.appointment.assistant_no_department'),Response::HTTP_BAD_REQUEST);
        }
        
        if ($assistant->department_id != $departmentId) {
            throw new \Exception(trans('messages.appointment.not_your_department'),Response::HTTP_FORBIDDEN);
        }
        
        if (!$this->repository->checkAppointmentBelongsToDepartment($id, $departmentId)) {
            throw new \Exception(trans('messages.appointment.not_in_department'),Response::HTTP_FORBIDDEN);
        }
        
        return $this->repository->deleteAppointment($id);
    }

    public function getDoctorAppointments(int $doctorId, ?string $dateStart = null, ?string $dateEnd = null, ?string $status = null, ?string $search = null, int $perPage = 10, int $page = 1): LengthAwarePaginator
    {
        return $this->repository->getDoctorAppointments($doctorId, $dateStart, $dateEnd, $status, $search, $perPage, $page);
    }

    public function getDoctorAvailableSlots(int $doctorId, string $date, int $departmentId): Collection
    {
        try {
            $parsedDate = Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            throw new \Exception(trans('messages.appointment.invalid_date'), Response::HTTP_BAD_REQUEST);
        }
        
        if (Carbon::parse($parsedDate)->startOfDay()->isPast()) {
            throw new \Exception(trans('messages.appointment.date_in_past'), Response::HTTP_BAD_REQUEST);
        }
        
        if (!$this->repository->checkDoctorBelongsToDepartment($doctorId, $departmentId)) {
            throw new \Exception(trans('messages.appointment.doctor_not_in_department'), Response::HTTP_FORBIDDEN);
        }
        
        return $this->repository->getDoctorAvailableSlots($doctorId, $parsedDate, $departmentId);
    }
    
    public function getPatientAppointments(int $patientId, ?string $dateStart = null, ?string $dateEnd = null, ?string $status = null, int $perPage = 10, int $page = 1): LengthAwarePaginator
    {
        if ($dateStart) {
            try {
                Carbon::parse($dateStart);
            } catch (\Exception $e) {
                throw new \Exception(trans('messages.appointment.invalid_date_format'), Response::HTTP_BAD_REQUEST);
            }
        }
        
        if ($dateEnd) {
            try {
                Carbon::parse($dateEnd);
            } catch (\Exception $e) {
                throw new \Exception(trans('messages.appointment.invalid_date_format'), Response::HTTP_BAD_REQUEST);
            }
        }
        
        if ($status && !in_array($status, Config::get('constants.appointments.statuses', ['scheduled', 'confirmed', 'cancelled', 'completed']))) {
            throw new \Exception(trans('messages.appointment.invalid_status'), Response::HTTP_BAD_REQUEST);
        }
        
        return $this->repository->getPatientAppointments($patientId, $dateStart, $dateEnd, $status, $perPage, $page);
    }
}