<?php

namespace App\Repositories;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Pagination\LengthAwarePaginator;

class DoctorDepartmentRepository implements DoctorDepartmentRepositoryInterface
{
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive): array
    {
        $doctor = Doctor::findOrFail($doctorId);
        Department::findOrFail($departmentId);

        $result = $doctor->departments()->syncWithoutDetaching([
            $departmentId => ['is_active' => $isActive] 
        ]);

        return $result;
    }

    public function getDoctorDepartments(string $doctorId,?string $search,int $perPage,int $page,string $sortField,string $sortDirection,?bool $isActive): LengthAwarePaginator
    {
        return Doctor::findOrFail($doctorId)
            ->departments()
            ->wherePivot('is_active', $isActive )
            ->search($search)
            ->sort($sortField, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function getDepartmentDoctors(string $departmentId,?string $search,int $perPage,int $page,string $sortField,string $sortDirection,?bool $isActive): LengthAwarePaginator
    {
        return Department::findOrFail($departmentId)
            ->doctors()
            ->with('user') 
            ->wherePivot('is_active', $isActive)
            ->search($search)
            ->sort($sortField, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);
    }
}