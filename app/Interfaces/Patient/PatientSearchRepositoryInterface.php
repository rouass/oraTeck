<?php

namespace App\Interfaces\Patient;

interface PatientSearchRepositoryInterface
{
    public function searchPatients(?string $search, int $departmentId, int $perPage, int $page, string $sortField, string $sortDirection);
    public function findByIdentifier(string $identifier);
    public function isPatientInDepartment(string $patientId, int $departmentId): bool;
    public function getLimitedPatientInfo(string $patientId): array;
}