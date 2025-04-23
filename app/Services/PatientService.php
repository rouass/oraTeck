<?php

namespace App\Services;

use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use App\Interfaces\PatientHospital\PatientHospitalRepositoryInterface; 
use Illuminate\Pagination\LengthAwarePaginator;

class PatientService {
    public function __construct(private readonly PatientRepositoryInterface $repository,private readonly HospitalRepositoryInterface $hospitalRepository,private readonly PatientHospitalRepositoryInterface $patientHospitalRepository)
    {}
    
    public function getPatientMedicalRecordAndAllergies(string $id)
    {
        return $this->repository->getUserMedicalRecordAndAllergies($id);
    }
    
    public function listPatients(?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection)
    {
        return $this->repository->listPatients($search, $perPage, $page, $sortField, $sortDirection);
    }
    
    public function createPatient(array $data)
    {
        $patient = $this->repository->create($data);
        
        $medicalRecord = $this->repository->createMedicalRecord(
            $patient->id,
            $data['hospital_id'],
            $data['doctor_id'] ?? null
        );
        
        $patient = $this->repository->updatePatientMedicalRecordId($patient->id, $medicalRecord->id);
        
        $this->patientHospitalRepository->registerPatientToHospital($patient->id, $data['hospital_id']);
        
        return $patient;
    }

    public function getGeneralInfoById(int $id): ?array
    {
      return  $this->repository->getGeneralInfoById($id);
    }

    public function getPatientHospitalRegistrations(int $patientId)
    {
        return $this->repository->getHospitalRegistrationsById($patientId);
    }
    public function generateAccessKey(int $patientId): array
    {
        $accessKey = $this->repository->generateAccessKey($patientId);
        
        return [
            'access_key' => $accessKey,
            'expiry' => now()->addMonth()->timestamp
        ];
    }

    public function validateAccessKey(string $accessKey): array
{
    $isValid = $this->repository->validateAccessKey($accessKey);
    
    if (!$isValid) {
        return [
            'valid' => false,
            'message' => trans("messages.invalid_expired_access_key")
        ];
    }
    
    $patient = $this->repository->findByAccessKey($accessKey);
    
    return [
        'valid' => true,
        'patient' => [
            'id' => $patient->getId(),
            'name' => $patient->getFullNameAttribute(),
            'expiry' => $patient->access_key_expiry
        ]
    ];
}
}