<?php

namespace App\Repositories\Patient;

use App\Interfaces\Patient\PatientStatusRepositoryInterface;
use App\Models\Patient;

class PatientStatusRepository implements PatientStatusRepositoryInterface
{
    public function __construct(private readonly Patient $patient)
    {}
    
    public function findById(string $id)
    {
        return $this->patient->with('user')->find($id);
    }
    
    public function getPatientHospitalRegistrations(string $patientId): array
    {
        $patient = $this->patient->with(['hospitals' => function($query) {
            $query->select(['hospitals.id', 'hospitals.name', 'hospital_patient.created_at as registration_date']);
        }])->find($patientId);
        
        if (!$patient || !$patient->hospitals) {
            return [];
        }
        
        return $patient->hospitals->map(function($hospital) {
            return [
                'hospital_id' => $hospital->id,
                'hospital_name' => $hospital->name,
                'registration_date' => $hospital->pivot->registration_date,
            ];
        })->toArray();
    }
    
    public function getPatientDepartmentRegistrations(string $patientId): array
    {
        $patient = $this->patient->with(['departments' => function($query) {
            $query->select(['departments.id', 'departments.name', 'department_patient.created_at as registration_date'])
                  ->with(['block:id,name,hospital_id', 'block.hospital:id,name']);
        }])->find($patientId);
        
        if (!$patient || !$patient->departments) {
            return [];
        }
        
        return $patient->departments->map(function($department) {
            return [
                'department_id' => $department->id,
                'department_name' => $department->name,
                'block_name' => $department->block->name ?? null,
                'hospital_id' => $department->block->hospital->id ?? null,
                'hospital_name' => $department->block->hospital->name ?? null,
                'registration_date' => $department->pivot->registration_date,
            ];
        })->toArray();
    }
}