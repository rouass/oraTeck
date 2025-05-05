<?php

namespace App\Interfaces\Patient;
use App\Http\Resources\PatientProfileResource;
interface PatientProfileRepositoryInterface
{
    public function findById(string $id);
    public function isPatientInDepartment(string $patientId, int $departmentId): bool;
    public function getFullPatientProfile(string $id): PatientProfileResource|array|null;
}