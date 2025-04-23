<?php

namespace App\Services;

use App\Interfaces\PatientDepartmentRegistrationServiceInterface;
use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Repositories\Admin\DepartmentRepository;
use App\Exceptions\PatientNotRegisteredToHospitalException;
use App\Exceptions\PatientAlreadyRegisteredToDepartmentException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientDepartmentService implements PatientDepartmentRegistrationServiceInterface
{
    public function __construct(
        private readonly DepartmentPatientRepositoryInterface $departmentPatientRepository,
        private readonly PatientRepositoryInterface $patientRepository,
        private readonly DepartmentRepository $departmentRepository
    ) {}

    public function registerPatientToDepartment(int $patientId, int $departmentId): array
    {
        $this->validateRegistration($patientId, $departmentId);
        
        $this->departmentPatientRepository->registerPatientToDepartment($patientId, $departmentId);
        
        $departments = $this->departmentPatientRepository->getDepartmentsByPatientId($patientId);
        
        return [
            'patient' => $this->patientRepository->findById($patientId),
            'departments' => $departments
        ];
    }
    
    public function validateRegistration(int $patientId, int $departmentId): bool
    {
        try {
            $patient = $this->patientRepository->findById($patientId);
            
            $department = $this->departmentRepository->getDepartmentById($departmentId);
            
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
}