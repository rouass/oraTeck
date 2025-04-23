<?php

namespace App\Services;

use App\Interfaces\PatientHospital\PatientHospitalRegistrationServiceInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientHospitalRegistrationService implements PatientHospitalRegistrationServiceInterface {
    private PatientRepositoryInterface $patientRepository;
    private HospitalRepositoryInterface $hospitalRepository;
    
    public function __construct(PatientRepositoryInterface $patientRepository,HospitalRepositoryInterface $hospitalRepository)
    {
        $this->patientRepository = $patientRepository;
        $this->hospitalRepository = $hospitalRepository;
    }
    
    public function registerPatientToHospital(int $patientId, int $hospitalId): array {
        $patient = $this->patientRepository->findById($patientId);
        if (!$patient) {
            throw new ModelNotFoundException(trans('messages.patient.not_found'));
        }
        
        $hospital = $this->hospitalRepository->findById($hospitalId);
        if (!$hospital) {
            throw new ModelNotFoundException(trans('messages.hospital.not_found'));
        }
        
        if ($this->hospitalRepository->isPatientRegistered($hospitalId, $patientId)) {
            throw new \Exception(trans('messages.patient.hospital.already_registered'));
        }
        
        $this->patientRepository->registerToHospital($patientId, $hospitalId);
        
        return [
            'patient_id' => $patientId,
            'hospital_id' => $hospitalId,
        ];
    }
}