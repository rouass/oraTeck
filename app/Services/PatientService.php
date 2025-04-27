<?php

namespace App\Services;

use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientService
{
    public function __construct(
        private readonly PatientRepositoryInterface $repository,
        private readonly HospitalRepositoryInterface $hospitalRepository
    ) {}
    
    public function listPatients(?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection)
    {
        return $this->repository->listPatients($search, $perPage, $page, $sortField, $sortDirection);
    }
    
    public function createPatient(array $data)
    {
        $data['role'] = config('constants.roles.patient');
        
        $patient = $this->repository->create($data);
        
        $medicalRecord = $this->repository->createMedicalRecord(
            $patient->id,
            $data['hospital_id'],
            $data['doctor_id'] ?? null
        );
        
        $patient = $this->repository->updatePatientMedicalRecordId($patient->id, $medicalRecord->id);
        
        $this->repository->registerToHospital($patient->id, $data['hospital_id']);
        
        if (!empty($data['department_id'])) {
            $this->registerPatientToDepartment($patient->id, $data['department_id']);
        }
        
        return $patient;
    }
    
    public function generateAccessKey(int $patientId): array
    {
        $departmentId = getAuthenticatedUser('api')->assistant->department_id;
        if (!$this->repository->isPatientInDepartment($patientId, $departmentId)) {
            throw new \Exception(trans('messages.patient.not_in_department'));
        }
        
        $accessKey = $this->repository->generateAccessKey($patientId);
        
        return [
            'access_key' => $accessKey,
            'expiry' => now()->addMonth()->timestamp
        ];
    }
    
    public function validateAccessKey(string $accessKey): array {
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