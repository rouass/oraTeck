<?php

namespace App\Repositories\Appointment;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\DoctorDepartmentWorkingDay;
use App\Interfaces\Appointment\AppointmentRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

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

    public function getDoctorAppointments(int $doctorId, ?string $dateStart, ?string $dateEnd, ?string $status, ?string $search, int $perPage, int $page): LengthAwarePaginator
    {
        $query = $this->model->where('doctor_id', $doctorId);

        if ($dateStart) {
            $query->where('date_hour', '>=', Carbon::parse($dateStart)->startOfDay()->timestamp);
        }
        if ($dateEnd) {
            $query->where('date_hour', '<=', Carbon::parse($dateEnd)->endOfDay()->timestamp);
        }
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($search) {
            $query->search($search);
        }

        return $query
            ->with(['patient.user', 'department'])
            ->orderBy('date_hour', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function getDoctorAvailableSlots(int $doctorId, string $date, int $departmentId): Collection
    {
        $selectedDate = Carbon::parse($date);
        $dayOfWeek = $selectedDate->dayOfWeek; 
        
        if (!$this->checkDoctorBelongsToDepartment($doctorId, $departmentId)) {
            return collect([]);
        }
        
        $workingDays = DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
            ->where('department_id', $departmentId)
            ->where('day', $dayOfWeek)
            ->get();
            
        if ($workingDays->isEmpty()) {
            return collect([]);
        }
        
        $startOfDay = $selectedDate->copy()->startOfDay()->timestamp;
        $endOfDay = $selectedDate->copy()->endOfDay()->timestamp;
        
        $existingAppointments = $this->model
            ->where('doctor_id', $doctorId)
            ->where('department_id', $departmentId)
            ->whereIn('status', [
                Config::get('constants.appointments.statuses.scheduled', 'scheduled'), 
                Config::get('constants.appointments.statuses.confirmed', 'confirmed')
            ])
            ->where(function($query) use ($startOfDay, $endOfDay) {
                $query->where(function($q) use ($startOfDay, $endOfDay) {
                    $q->whereRaw('CAST(date_hour as UNSIGNED) >= ?', [$startOfDay])
                      ->whereRaw('CAST(date_hour as UNSIGNED) <= ?', [$endOfDay]);
                });
            })
            ->get();
            
        $bookedTimes = [];
        foreach ($existingAppointments as $appointment) {
            $time = Carbon::createFromTimestamp($appointment->date_hour)->format('H:i');
            $bookedTimes[] = $time;
        }
        
        
        $allSlots = collect();
        $slotDuration = Config::get('constants.appointments.slot_duration');
        
        foreach ($workingDays as $workingDay) {
            $startTime = Carbon::parse($workingDay->getStartTime());
            $endTime = Carbon::parse($workingDay->getEndTime());
            
            Log::debug('Working hours for doctor ' . $doctorId . ': ' . 
                      $startTime->format('H:i') . ' - ' . $endTime->format('H:i'));
            
            $currentSlot = clone $startTime;
            
            while ($currentSlot < $endTime) {
                $slotStart = $currentSlot->format('H:i');
                $slotEnd = (clone $currentSlot)->addMinutes($slotDuration)->format('H:i');
                
                $slotDateTime = Carbon::parse($date . ' ' . $slotStart);
                $slotDateTimeString = $slotDateTime->format('Y-m-d H:i:s');
                $slotTimestamp = $slotDateTime->timestamp;
                
                if ($slotDateTime->isPast()) {
                    $currentSlot->addMinutes($slotDuration);
                    continue;
                }
                
                $isAvailable = !in_array($slotStart, $bookedTimes);
                
                if ($isAvailable) {
                    $allSlots->push([
                        'start_time' => $slotStart,
                        'end_time' => $slotEnd,
                        'date_hour' => $slotDateTimeString,
                        'timestamp' => $slotTimestamp,
                        'is_available' => true
                    ]);
                }
                
                $currentSlot->addMinutes($slotDuration);
            }
        }
        
        return $allSlots->sortBy('start_time')->values();
    }

    public function getPatientAppointments(int $patientId, ?string $dateStart = null, ?string $dateEnd = null, ?string $status = null, int $perPage = 10, int $page = 1): LengthAwarePaginator
    {
        $query = $this->model->where('patient_id', $patientId);

        if ($dateStart) {
            $query->where('date_hour', '>=', Carbon::parse($dateStart)->startOfDay()->timestamp);
        }
        
        if ($dateEnd) {
            $query->where('date_hour', '<=', Carbon::parse($dateEnd)->endOfDay()->timestamp);
        }
        
        if ($status) {
            $query->where('status', $status);
        }

        return $query
            ->with(['doctor.user', 'department'])
            ->orderBy('date_hour', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);
    }
}