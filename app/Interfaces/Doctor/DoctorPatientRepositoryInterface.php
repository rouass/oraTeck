<?php

namespace App\Interfaces\Doctor;

use App\Models\Doctor;
use App\Models\Patient;

interface DoctorPatientRepositoryInterface 
{
    public function listDoctorPatients(int $doctorId, ?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection);
    public function findPatient(string $patientId): ?Patient;
    public function findDoctor(string $doctorId): ?Doctor;
    public function isDoctorAssignedToPatient(string $patientId, string $doctorId): bool;
    public function assignDoctorToPatient(string $patientId, string $doctorId, bool $isActive): bool;
    public function updateDoctorPatientAssignment(string $patientId, string $doctorId, bool $isActive): bool;
    public function getPatientDetails(int $patientId);
}