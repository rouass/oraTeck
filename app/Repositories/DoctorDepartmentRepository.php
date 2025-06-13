<?php

namespace App\Repositories;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\DepartmentDoctor;
use App\Models\DoctorDepartmentWorkingDay;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DoctorDepartmentRepository implements DoctorDepartmentRepositoryInterface
{
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive, array $workingDays = []): array
    {
        [$doctor, $department] = $this->findDoctorAndDepartment($doctorId, $departmentId);

        $this->validateWorkingDays($doctorId, $departmentId, $workingDays);

        DB::beginTransaction();
        try {
            $result = $doctor->departments()->syncWithoutDetaching([
                $department->getId() => ['is_active' => $isActive] 
            ]);
            
            foreach ($workingDays as $dayInfo) {
                DoctorDepartmentWorkingDay::updateOrCreate(
                    [
                        'doctor_id' => $doctorId,
                        'department_id' => $departmentId,
                        'day' => $dayInfo['day']
                    ],
                    [
                        'start_time' => $dayInfo['start_time'],
                        'end_time' => $dayInfo['end_time']
                    ]
                );
            }
            
            DB::commit();
            
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error assigning doctor to department', [
                'doctor_id' => $doctorId,
                'department_id' => $departmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function getDoctorDepartments(
        string $doctorId, 
        ?string $search, 
        int $perPage, 
        int $page, 
        string $sortField, 
        string $sortDirection, 
        ?bool $isActive
    ): LengthAwarePaginator {
        $doctor = Doctor::findOrFail($doctorId);
    
        if (!$doctor) {
            throw new ModelNotFoundException(trans('messages.doctor.not_found'));
        }
    
        $query = $doctor->departments();
        $query->withPivot('deleted_at');
       
        if (isset($isActive)) {
            $query->wherePivot('is_active', $isActive);
        }
        
        $query->with(['block.hospital']);
        
        $query->search($search)
            ->sort($sortField, $sortDirection);
            
        $departments = $query->paginate($perPage, ['*'], 'page', $page);
        
        $departments->getCollection()->each(function ($department) use ($doctorId) {
            $workingDays = DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                ->where('department_id', $department->id)
                ->select('day', 'start_time', 'end_time')
                ->get()
                ->toArray();
                
            $department->working_days = $workingDays;
        });

        return $departments;
    }
    
    public function getDepartmentDoctors(
        string $departmentId, 
        ?string $search, 
        int $perPage, 
        int $page, 
        string $sortField, 
        string $sortDirection, 
        ?bool $isActive
    ): LengthAwarePaginator {
        $department = Department::findOrFail($departmentId);
    
        if (!$department) {
            throw new ModelNotFoundException(
                trans('messages.department.not_found')
            );
        }
    
        $query = $department->doctors()
            ->with('user');
        $query->withPivot('deleted_at');
        
        if (isset($isActive)) {
            $query->wherePivot('is_active', $isActive);
        }
        
        $query->search($search)
              ->sort($sortField, $sortDirection);
              
        $doctors = $query->paginate($perPage, ['*'], 'page', $page);
        
        $doctors->getCollection()->each(function ($doctor) use ($departmentId) {
            $workingDays = DoctorDepartmentWorkingDay::where('doctor_id', $doctor->id)
                ->where('department_id', $departmentId)
                ->select('day', 'start_time', 'end_time')
                ->get()
                ->toArray();
                
            $doctor->working_days = $workingDays;
        });
    
        return $doctors;
    }
    
    public function removeDoctorFromDepartment(string $doctorId, string $departmentId): bool
    {
        DB::beginTransaction();
        try {
            $this->findDoctorAndDepartment($doctorId, $departmentId);
            $departmentDoctor = DepartmentDoctor::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->first();

            if (!$departmentDoctor) {
                throw new ModelNotFoundException(trans('messages.department.doctor_not_found'));
            }
            $departmentDoctor->softDeleteDepartment();
            DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->delete();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function restoreDoctorToDepartment(string $doctorId, string $departmentId): bool
    {
        DB::beginTransaction();
        try {
            $this->findDoctorAndDepartment($doctorId, $departmentId);
            $departmentDoctor = DepartmentDoctor::onlyTrashed()
                ->where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->first();

            if (!$departmentDoctor) {
                throw new ModelNotFoundException(trans('messages.department.doctor_not_found'));
            }
            
            $departmentDoctor->restoreDepartment();

            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateDepartmentStatus(string $doctorId, string $departmentId, bool $isActive): bool
    {
            $doctor = Doctor::findOrFail($doctorId);
            $department = Department::findOrFail($departmentId);

            $pivot = $doctor->departments()
                ->wherePivot('department_id', $department->getId())
                ->first();

            if (!$pivot) {
            throw new \Exception(trans('messages.department.doctor_not_found'));
            }

            $result = $pivot->pivot->setIsActive($isActive)->save();
            return $result;
    }

    public function updateDoctorWorkingDays(string $doctorId, string $departmentId, array $workingDays): bool
    {
        $this->validateWorkingDays($doctorId, $departmentId, $workingDays);

        DB::beginTransaction();
        try {
            $departmentDoctor = DepartmentDoctor::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->first();

            if (!$departmentDoctor) {
                throw new ModelNotFoundException(trans('messages.department.doctor_not_found'));
            }

            foreach ($workingDays as $dayInfo) {
                DoctorDepartmentWorkingDay::updateOrCreate(
                    [
                        'doctor_id' => $doctorId,
                        'department_id' => $departmentId,
                        'day' => $dayInfo['day']
                    ],
                    [
                        'start_time' => $dayInfo['start_time'],
                        'end_time' => $dayInfo['end_time']
                    ]
                );
            }
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function addDoctorWorkingDays(string $doctorId, string $departmentId, array $workingDays): bool
    {
        $this->validateWorkingDays($doctorId, $departmentId, $workingDays);

        DB::beginTransaction();
        try {
            $departmentDoctor = DepartmentDoctor::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->first();

            if (!$departmentDoctor) {
                throw new ModelNotFoundException(trans('messages.department.doctor_not_found'));
            }

            foreach ($workingDays as $dayInfo) {
                $existingDay = DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                    ->where('department_id', $departmentId)
                    ->where('day', $dayInfo['day'])
                    ->first();

                if (!$existingDay) {
                    DoctorDepartmentWorkingDay::create([
                        'doctor_id' => $doctorId,
                        'department_id' => $departmentId,
                        'day' => $dayInfo['day'],
                        'start_time' => $dayInfo['start_time'],
                        'end_time' => $dayInfo['end_time']
                    ]);
                }
            }
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function removeDoctorWorkingDays(string $doctorId, string $departmentId, array $days): bool
    {
        DB::beginTransaction();
        try {
            DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->whereIn('day', $days)
                ->delete();
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function replaceDoctorWorkingDays(string $doctorId, string $departmentId, array $workingDays): bool
    {
        $this->validateWorkingDays($doctorId, $departmentId, $workingDays);

        DB::beginTransaction();
        try {
            $departmentDoctor = DepartmentDoctor::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->first();

            if (!$departmentDoctor) {
                throw new ModelNotFoundException(trans('messages.department.doctor_not_found'));
            }

            DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->delete();
            
            foreach ($workingDays as $dayInfo) {
                DoctorDepartmentWorkingDay::create([
                    'doctor_id' => $doctorId,
                    'department_id' => $departmentId,
                    'day' => $dayInfo['day'],
                    'start_time' => $dayInfo['start_time'],
                    'end_time' => $dayInfo['end_time']
                ]);
            }
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function findDoctorAndDepartment(string $doctorId, string $departmentId): array
    {
        $doctor = Doctor::find($doctorId);
        $department = Department::find($departmentId);

        if (!$doctor) {
            throw new ModelNotFoundException(
                trans('messages.doctor.not_found')
            );
        }
        if (!$department) {
            throw new ModelNotFoundException(
                trans('messages.department.not_found')
            );
        }
        return [$doctor, $department];
    }

    protected function validateWorkingDays(string $doctorId, string $departmentId, array $workingDays): void
    {
        $conflicts = $this->findScheduleConflicts($doctorId, $departmentId, $workingDays);
        
        if (!empty($conflicts)) {
            throw new \Exception(json_encode($conflicts));
        }
    }
    
    public function findScheduleConflicts(string $doctorId, string $departmentId, array $workingDays): array
    {
        $conflicts = [];
        $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        
        $doctor = Doctor::with('user')->find($doctorId);
        $doctorName = $doctor->user->name ?? "Doctor #$doctorId";
        
        foreach ($workingDays as $dayInfo) {
            $day = $dayInfo['day'];
            $startTime = $dayInfo['start_time'];
            $endTime = $dayInfo['end_time'];
            $dayName = $dayNames[$day] ?? "Day $day";
            
            $existingSchedules = DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                ->where('department_id', '!=', $departmentId)
                ->where('day', $day)
                ->with('department')
                ->get();
            
            foreach ($existingSchedules as $schedule) {
                if ($this->isTimeOverlap($startTime, $endTime, $schedule->start_time, $schedule->end_time)) {
                    $conflictDept = Department::find($schedule->department_id);
                    
                    $conflicts[] = [
                        'day' => $day,
                        'day_name' => $dayName,
                        'proposed_schedule' => [
                            'department_id' => $departmentId,
                            'department_name' => Department::find($departmentId)->name ?? '',
                            'start_time' => $startTime,
                            'end_time' => $endTime
                        ],
                        'conflicting_schedule' => [
                            'department_id' => $schedule->department_id,
                            'department_name' => $conflictDept->name ?? '',
                            'start_time' => $schedule->start_time,
                            'end_time' => $schedule->end_time
                        ],
                        'doctor' => [
                            'id' => $doctorId,
                            'name' => $doctorName
                        ],
                        'message' => "Schedule conflict on $dayName: Doctor is already scheduled in {$conflictDept->name} from {$schedule->start_time} to {$schedule->end_time}"
                    ];
                }
            }
        }
        
        return $conflicts;
    }
    
    public function getDoctorSchedule(string $doctorId): array
    {
        $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $schedules = [];
        
        $workingDays = DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
            ->get();
            
        foreach ($workingDays as $schedule) {
            $department = Department::find($schedule->department_id);
            $dayName = $dayNames[$schedule->day] ?? "Day {$schedule->day}";
            
            $schedules[] = [
                'day' => $schedule->day,
                'day_name' => $dayName,
                'department_id' => $schedule->department_id,
                'department_name' => $department->name ?? '',
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time
            ];
        }
        
        usort($schedules, function($a, $b) {
            if ($a['day'] == $b['day']) {
                return $a['start_time'] <=> $b['start_time'];
            }
            return $a['day'] <=> $b['day'];
        });
        
        return $schedules;
    }

    protected function isTimeOverlap(string $start1, string $end1, string $start2, string $end2): bool
    {
        return (
            ($start1 >= $start2 && $start1 < $end2) || 
            ($end1 > $start2 && $end1 <= $end2) ||   
            ($start1 <= $start2 && $end1 >= $end2)  
        );
    }
}