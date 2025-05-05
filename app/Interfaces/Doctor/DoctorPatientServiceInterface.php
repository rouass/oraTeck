<?php

namespace App\Interfaces\Doctor;

interface DoctorPatientServiceInterface {
    public function listDoctorPatients(int $doctorId, ?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection);
    public function isDoctorAssignedToPatient(string $patientId, string $doctorId): bool;
    public function getPatientDetails(int $patientId);
    public function assignDoctorToPatient(string $patientId, string $doctorId, bool $isActive): array;
}