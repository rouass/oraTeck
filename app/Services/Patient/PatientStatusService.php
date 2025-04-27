<?php

namespace App\Services\Patient;

use App\Interfaces\Patient\PatientStatusRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientStatusService
{
    public function __construct(private readonly PatientStatusRepositoryInterface $patientStatusRepository)
    {}
    
    public function getPatientStatus(string $id): array
    {
        $patient = $this->patientStatusRepository->findById($id);
        
        if (!$patient) {
            throw new ModelNotFoundException(trans('messages.patient.not_found'));
        }
        
        $hospitalRegistrations = $this->patientStatusRepository->getPatientHospitalRegistrations($id);
        $departmentRegistrations = $this->patientStatusRepository->getPatientDepartmentRegistrations($id);
        
        return [
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->user->first_name . ' ' . $patient->user->last_name,
            ],
            'hospitals' => $hospitalRegistrations,
            'departments' => $departmentRegistrations
        ];
    }
}