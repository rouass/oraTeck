<?php

namespace App\Services\Patient;

use App\Interfaces\Patient\PatientSearchRepositoryInterface; 
use Illuminate\Pagination\LengthAwarePaginator;

class PatientSearchService {
    public function __construct(private readonly PatientSearchRepositoryInterface $patientSearchRepository)
    {}
     
    public function searchPatients(?string $search, int $departmentId, int $perPage, int $page, string $sortField, string $sortDirection)
    {
        if (!$search) {
            $results = $this->patientSearchRepository->searchPatients(null,$departmentId,$perPage,$page,$sortField,$sortDirection);
             
            $results->status = 'department_access';
            $results->message = trans('messages.patient.found_in_department');
             
            return $results;
        }
         
        $patient = $this->patientSearchRepository->findByIdentifier($search);
         
        if ($patient) {
            if ($this->patientSearchRepository->isPatientInDepartment($patient->id, $departmentId)) {
                $results = $this->patientSearchRepository->searchPatients($search,$departmentId,$perPage,$page,$sortField,$sortDirection);
                 
                if (count($results->items()) > 0) {
                    $results->status = 'department_access';
                    $results->message = trans('messages.patient.found_in_department');
                    return $results;
                }
            }
             
            $limitedInfo = $this->patientSearchRepository->getLimitedPatientInfo($patient->id);
             
            if (!empty($limitedInfo)) {
                $items = collect([$limitedInfo]);
                $paginator = new LengthAwarePaginator($items,1,$perPage,$page);
                 
                switch($limitedInfo['location_status']) {
                    case 'same_hospital':
                        $paginator->status = 'same_hospital_only';
                        $paginator->message = trans('messages.patient.found_in_hospital_but_restricted');
                        break;
                    case 'other_hospital':
                        $paginator->status = 'other_hospital_only';
                        $paginator->message = trans('messages.patient.found_in_other_hospital');
                        break;
                    default:
                        $paginator->status = 'external_patient';
                        $paginator->message = trans('messages.patient.external_patient');
                }
                 
                return $paginator;
            }
        }
         
        $results = $this->patientSearchRepository->searchPatients($search,$departmentId,$perPage,$page,$sortField,$sortDirection);
         
        if (count($results->items()) === 0) {
            $results->status = 'not_registered';
            $results->message = trans('messages.patient.not_registered');
        } else {
            $results->status = 'department_access';
            $results->message = trans('messages.patient.found_in_department');
        }
         
        return $results;
    }
} 