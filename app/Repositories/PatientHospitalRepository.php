<?php

namespace App\Repositories;

use App\Interfaces\PatientHospital\PatientHospitalRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Carbon\Carbon;

class PatientHospitalRepository implements PatientHospitalRepositoryInterface {
    private PatientRepositoryInterface $patientRepository;
    private HospitalRepositoryInterface $hospitalRepository;
    
    public function __construct(PatientRepositoryInterface $patientRepository,HospitalRepositoryInterface $hospitalRepository)
    {
        $this->patientRepository = $patientRepository;
        $this->hospitalRepository = $hospitalRepository;
    }
    
    public function registerPatientToHospital(int $patientId, int $hospitalId): array {
        $patient = $this->patientRepository->findById($patientId);
        $hospital = $this->hospitalRepository->findById($hospitalId);
        $this->patientRepository->registerToHospital($patientId, $hospitalId);
        
        return [
            'patient_id' => $patientId,
            'hospital_id' => $hospitalId,
            
        ];
    }
}