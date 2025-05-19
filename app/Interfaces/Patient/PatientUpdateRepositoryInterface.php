<?php

namespace App\Interfaces\Patient;

interface PatientUpdateRepositoryInterface
{
    public function findById(string $id);
    public function isPatientInDepartment(string $patientId, int $departmentId): bool;
    public function updateUserFields(string $userId, array $data): bool;
    public function updatePatientFields(string $patientId, array $data): bool;
    public function getFullPatientProfile(string $id): array;
}