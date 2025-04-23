<?php

namespace App\Interfaces\PatientHospital;

interface PatientHospitalRegistrationServiceInterface
{
    public function registerPatientToHospital(int $patientId, int $hospitalId): array;
}