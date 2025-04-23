<?php

namespace App\Interfaces;

interface PatientDepartmentRegistrationServiceInterface
{
    public function registerPatientToDepartment(int $patientId, int $departmentId): array;
    public function isPatientRegisteredInDepartment(int $patientId, int $departmentId): bool;
}