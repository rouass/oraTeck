<?php

namespace App\Repositories;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\DepartmentDoctor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class DoctorDepartmentRepository implements DoctorDepartmentRepositoryInterface
{
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive): array
    {
        [$doctor, $department] = $this->findDoctorAndDepartment($doctorId, $departmentId);

        $result = $doctor->departments()->syncWithoutDetaching([
            $department->getId() => ['is_active' => $isActive] 
        ]);

        return $result;
    }

    public function getDoctorDepartments(string $doctorId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection, ?bool $isActive): LengthAwarePaginator {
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

        return $query->paginate($perPage, ['*'], 'page', $page);
    }
    
    public function getDepartmentDoctors(string $departmentId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection, ?bool $isActive): LengthAwarePaginator {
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
    
        return $query->paginate($perPage, ['*'], 'page', $page);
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