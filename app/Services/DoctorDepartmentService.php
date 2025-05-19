<?php

namespace App\Services;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class DoctorDepartmentService {
    public function __construct(private readonly DoctorDepartmentRepositoryInterface $repository)
    {}
    
    public function assignDepartment(
        string $doctorId, 
        string $departmentId,
        bool $isActive = true,
        array $workingDays = []
    ): array
    {
        return $this->repository->assignDepartment($doctorId, $departmentId, $isActive, $workingDays);
    }
    
    public function removeDoctorFromDepartment(string $doctorId, string $departmentId): bool
    {
        return $this->repository->removeDoctorFromDepartment($doctorId, $departmentId);
    }
    
    public function restoreDoctorToDepartment(string $doctorId, string $departmentId): bool
    {
        return $this->repository->restoreDoctorToDepartment($doctorId, $departmentId);
    }
    
    public function updateDepartmentStatus(string $doctorId, string $departmentId, bool $isActive): bool
    {
        return $this->repository->updateDepartmentStatus($doctorId, $departmentId, $isActive);
    }
    
    public function updateDoctorWorkingDays(string $doctorId, string $departmentId, array $workingDays): bool
    {
        return $this->repository->updateDoctorWorkingDays($doctorId, $departmentId, $workingDays);
    }
}