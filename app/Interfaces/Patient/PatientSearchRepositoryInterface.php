<?php

namespace App\Interfaces\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

interface PatientSearchRepositoryInterface
{
    public function searchPatients(?string $search, int $departmentId, int $perPage, int $page, string $sortField, string $sortDirection): LengthAwarePaginator;
    public function findByIdentifier(string $identifier);
    public function isPatientInDepartment($patientId, int $departmentId): bool;
    public function getLimitedPatientInfo($patientId): array;
}