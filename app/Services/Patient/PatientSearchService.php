<?php

namespace App\Services\Patient;

use App\Interfaces\Patient\PatientSearchRepositoryInterface;

class PatientSearchService
{
    public function __construct(private readonly PatientSearchRepositoryInterface $patientSearchRepository)
    {}
    
    public function searchPatients(?string $search, int $departmentId, int $perPage, int $page, string $sortField, string $sortDirection)
    {
        if ($search) {
            $patient = $this->patientSearchRepository->findByIdentifier($search);
            
            if ($patient && !$this->patientSearchRepository->isPatientInDepartment($patient->id, $departmentId)) {
                return ['data' => [$this->patientSearchRepository->getLimitedPatientInfo($patient->id)],'message' => trans('messages.patient.found_but_restricted'),'total','current_page','per_page','last_page'];
            }
        }
        
        return $this->patientSearchRepository->searchPatients($search,$departmentId,$perPage,$page,$sortField,$sortDirection);
    }
    
}