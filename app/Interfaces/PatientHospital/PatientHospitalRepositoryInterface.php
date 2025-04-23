<?php

namespace App\Interfaces\PatientHospital;

use App\Models\Hospital;

interface PatientHospitalRepositoryInterface
{
    public function registerPatientToHospital(int $patientId, int $hospitalId): array ;

}