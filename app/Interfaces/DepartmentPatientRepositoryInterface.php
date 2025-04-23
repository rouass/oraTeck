<?php

namespace App\Interfaces;

interface DepartmentPatientRepositoryInterface
{
    public function registerPatientToDepartment(int $patientId, int $departmentId): bool;
    public function isPatientRegisteredInDepartment(int $patientId, int $departmentId): bool;
}