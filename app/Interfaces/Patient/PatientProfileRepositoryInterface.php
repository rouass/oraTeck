<?php

namespace App\Interfaces\Patient;

interface PatientProfileRepositoryInterface
{
    public function findById(string $id);
    public function isPatientInDepartment(string $patientId, int $departmentId): bool;
    public function getFullPatientProfile(string $id): array;
}