<?php

namespace App\Services;

use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Repositories\Admin\DepartmentRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientDepartmentService {
    public function __construct(
        private readonly DepartmentPatientRepositoryInterface $departmentPatientRepository,
        private readonly PatientRepositoryInterface $patientRepository,
        private readonly DepartmentRepository $departmentRepository
    ) {}
    
    public function registerPatientToDepartment(int $patientId, int $departmentId, string $accessKey): array
    {
        $patient = $this->patientRepository->findById($patientId);
        if (!$patient || $patient->access_key !== $accessKey) {
            throw new \Exception(trans('messages.invalid_access_key'));
        }
        
        $this->validateRegistration($patientId, $departmentId);
        
        $this->departmentPatientRepository->registerPatientToDepartment($patientId, $departmentId);
        
        return [
            'patient_id' => $patientId,
            'department_id' => $departmentId,
            'status' => 'registered'
        ];
    }
    
    public function validateRegistration(int $patientId, int $departmentId): bool
    {
        try {
            $patient = $this->patientRepository->findById($patientId);
            if (!$patient) {
                throw new ModelNotFoundException(trans('messages.patient.not_found'));
            }
            
            $department = $this->departmentRepository->getDepartmentById($departmentId);
            if (!$department) {
                throw new ModelNotFoundException(trans('messages.department.not_found'));
            }
            
            $hospitalId = $department->block->hospital_id;
            
            if (!$patient->isRegisteredAtHospital($hospitalId)) {
                throw new \Exception(trans('messages.patient.not_registered_to_hospital'));
            }
            
            if ($this->departmentPatientRepository->isPatientRegisteredInDepartment($patientId, $departmentId)) {
                throw new \Exception(trans('messages.patient.already_registered_to_department'));
            }
            
            return true;
        } catch (ModelNotFoundException $e) {
            throw $e;
        }
    }
    
    public function getDepartmentDetails(int $departmentId)
    {
        return $this->departmentPatientRepository->getDepartmentById($departmentId);
    }
    
    public function getDepartmentPatients(int $departmentId, ?string $search = null, ?int $perPage = null, ?int $page = null, ?string $sortField = null, ?string $sortDirection = null)
    {
        return $this->departmentPatientRepository->getDepartmentPatients($departmentId,  $search,  $perPage,  $page,  $sortField,  $sortDirection  );
    }
}