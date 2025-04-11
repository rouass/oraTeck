<?php

namespace App\Interfaces;

interface DoctorDepartmentRepositoryInterface
{
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive): array;
}