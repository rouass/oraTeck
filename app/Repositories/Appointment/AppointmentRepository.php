<?php

namespace App\Repositories\Appointment;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Interfaces\Appointment\AppointmentRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    protected $model;
    
    public function __construct(Appointment $model)
    {
        $this->model = $model;
    }
    
    public function getDepartmentAppointments(int $departmentId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->where('department_id', $departmentId)
            ->search($filters['search'] ?? null)
            ->filterByDate($filters['date'] ?? null)
            ->filterByDoctor($filters['doctor_id'] ?? null)
            ->filterByStatus($filters['status'] ?? null)
            ->orderBy('date_hour');

        $perPage = $filters['per_page'];

        return $query->with(['doctor.user', 'patient.user'])->paginate($perPage);
    }

    
    public function getAppointmentById(int $id)
    {
        return $this->model->with(['doctor.user', 'patient.user', 'department'])->findOrFail($id);
    }
    
    public function createAppointment(array $appointmentData)
    {
        return $this->model->create($appointmentData);
    }
    
    public function updateAppointment(int $id, array $appointmentData)
    {
        $appointment = $this->getAppointmentById($id);
        $appointment->update($appointmentData);
        return $appointment;
    }
    
    public function deleteAppointment(int $id): bool
    {
        $appointment = $this->getAppointmentById($id);
        return $appointment->delete();
    }
    
    public function checkDoctorBelongsToDepartment(int $doctorId, int $departmentId): bool
    {
        $doctor = Doctor::find($doctorId);
        if (!$doctor) {
            return false;
        }
        
        return $doctor->departments()
            ->where('department_id', $departmentId)
            ->wherePivot('is_active', true)
            ->exists();
    }
    
    public function checkPatientBelongsToDepartment(int $patientId, int $departmentId): bool
    {
        $patient = Patient::find($patientId);
        if (!$patient) {
            return false;
        }
        
        return $patient->departments()
            ->where('department_id', $departmentId)
            ->exists();
    }
    
    public function checkAppointmentBelongsToDepartment(int $appointmentId, int $departmentId): bool
    {
        return $this->model
            ->where('id', $appointmentId)
            ->where('department_id', $departmentId)
            ->exists();
    }
    public function getDoctorAppointments(int $doctorId,?string $dateStart = null,?string $dateEnd   = null,?string $status = null,int $perPage,int $page): LengthAwarePaginator
    {
        $query = $this->model->where('doctor_id', $doctorId);

        if ($dateStart) {
            $query->where('date_hour', '>=', Carbon::parse($dateStart)->startOfDay());
        }
        if ($dateEnd) {
            $query->where('date_hour', '<=', Carbon::parse($dateEnd)->endOfDay());
        }
        if ($status) {
            $query->where('status', $status);
        }

        return $query
            ->with(['patient.user', 'department'])
            ->orderBy('date_hour', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }
}