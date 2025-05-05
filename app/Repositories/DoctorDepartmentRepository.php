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

        DB::beginTransaction();
        try {
            $result = $doctor->departments()->syncWithoutDetaching([
                $department->getId() => ['is_active' => $isActive] 
            ]);
            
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
            
            log::info('Doctor assigned to department', [
                'doctor_id' => $doctorId,
                'department_id' => $departmentId,
                'is_active' => $isActive,
                'working_days' => $workingDays,
                'result' => $result
            ]);
            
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
            $departmentDoctor = DepartmentDoctor::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->first();

            if (!$departmentDoctor) {
                throw new ModelNotFoundException(trans('messages.department.doctor_not_found'));
            }

            DoctorDepartmentWorkingDay::where('doctor_id', $doctorId)
                ->where('department_id', $departmentId)
                ->delete();
                
            $departmentDoctor->softDeleteDepartment();
            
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
            $departmentDoctor = DepartmentDoctor::withTrashed()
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

        return $pivot->pivot->setIsActive($isActive)->save();
    }

    public function updateDoctorWorkingDays(string $doctorId, string $departmentId, array $workingDays): bool
    {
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
}