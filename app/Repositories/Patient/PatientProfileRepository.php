<?php

namespace App\Repositories\Patient;

use App\Interfaces\Patient\PatientProfileRepositoryInterface;
use App\Models\Patient;
use App\Http\Resources\PatientProfileResource;

class PatientProfileRepository implements PatientProfileRepositoryInterface
{
    public function __construct(private readonly Patient $patient)
    {}
    
    public function findById(string $id)
    {
        return $this->patient->find($id);
    }
    
    public function isPatientInDepartment(string $patientId, int $departmentId): bool
    {
        return $this->patient->where('id', $patientId)
            ->whereHas('departments', function($q) use ($departmentId) {$q->where('departments.id', $departmentId);})
            ->exists();
    }
    
    public function getFullPatientProfile(string $id): ?PatientProfileResource
    {
        $patient = $this->patient->with(['user','medicalRecord','allergies','hospitals:id,name','departments:id,name','doctors.user:id,first_name,last_name'])->find($id);
        
        if (!$patient) {
            return null;
        }
        
        return $patient ? new PatientProfileResource($patient) : null;
    }
}