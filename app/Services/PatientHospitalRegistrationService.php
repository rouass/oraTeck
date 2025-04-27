<?php

namespace App\Services;

use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientHospitalRegistrationService
{
    public function __construct(
        private readonly PatientRepositoryInterface $patientRepository,
        private readonly HospitalRepositoryInterface $hospitalRepository
    ) {}
    
    public function registerPatientToHospital(int $patientId, int $hospitalId, string $accessKey): array
    {
        $patient = $this->patientRepository->findById($patientId);
        if (!$patient || $patient->access_key !== $accessKey) {
            throw new \Exception(trans('messages.invalid_access_key'));
        }
        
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
            'status' => 'registered'
        ];
    }
}