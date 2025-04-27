<?php

namespace App\Interfaces\Patient;

interface PatientStatusRepositoryInterface
{
    public function findById(string $id);
    public function getPatientHospitalRegistrations(string $patientId): array;
    public function getPatientDepartmentRegistrations(string $patientId): array;
}