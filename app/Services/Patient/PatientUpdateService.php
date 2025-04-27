<?php

namespace App\Services\Patient;

use App\Interfaces\Patient\PatientUpdateRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class PatientUpdateService
{
    public function __construct(private readonly PatientUpdateRepositoryInterface $patientUpdateRepository)
    {}
 
    public function updatePatient(string $id, ?string $firstName, ?string $lastName, ?string $email, ?string $dateOfBirth, ?string $phoneNumber,?string $gender,?string $bloodGroup,?string $emergencyContactName,?string $emergencyContactPhone): array 
    {
        DB::beginTransaction();
        
        try {
            $patient = $this->patientUpdateRepository->findById($id);
            
            if (!$patient) {
                throw new ModelNotFoundException(trans('messages.patient.not_found'));
            }
            
            $departmentId = getAuthenticatedUser('api')->assistant->department_id;
            if (!$this->patientUpdateRepository->isPatientInDepartment($id, $departmentId)) {
                throw new \Exception(trans('messages.patient.not_in_department'));
            }
            $userFields = [];
            
                $userFields['first_name'] = $firstName;
                $userFields['last_name'] = $lastName;
                $userFields['email'] = $email;
                $userFields['date_of_birth'] = $dateOfBirth;
                $userFields['phone_number'] = $phoneNumber;
            
                $this->patientUpdateRepository->updateUserFields($patient->user_id, $userFields);
            $patientFields = [];
            
                $patientFields['gender'] = $gender;
                $patientFields['blood_group'] = $bloodGroup;
                $patientFields['emergency_contact_name'] = $emergencyContactName;
                $patientFields['emergency_contact_phone'] = $emergencyContactPhone;
                $this->patientUpdateRepository->updatePatientFields($id, $patientFields);
            
            DB::commit();
            
            return $this->patientUpdateRepository->getFullPatientProfile($id);
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}