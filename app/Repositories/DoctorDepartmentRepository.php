<?php
namespace App\Repositories;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DoctorDepartmentRepository implements DoctorDepartmentRepositoryInterface
{
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive): array
    {
        $doctor = Doctor::findOrFail($doctorId);
        Department::findOrFail($departmentId);

        $result = $doctor->departments()->syncWithoutDetaching([
            departmentId => ['is_active' => $isActive]
        ]);

        return $result;
    }
}