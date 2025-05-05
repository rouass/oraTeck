<?php

namespace App\Services\Patient;

use App\Interfaces\Patient\PatientProfileRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Resources\PatientProfileResource;

class PatientProfileService
{
    public function __construct(private readonly PatientProfileRepositoryInterface $patientProfileRepository)
    {}
    
    public function getPatientProfile(string $id): PatientProfileResource
    {
        $patient = $this->patientProfileRepository->findById($id);
        
        if (!$patient) {
            throw new ModelNotFoundException(trans('messages.patient.not_found'));
        }
        
        $departmentId = getAuthenticatedUser('api')->assistant->department_id;
        if (!$this->patientProfileRepository->isPatientInDepartment($id, $departmentId)) {
            throw new \Exception(trans('messages.patient.not_in_department'));
        }
        
        return $this->patientProfileRepository->getFullPatientProfile($id);
    }
}
