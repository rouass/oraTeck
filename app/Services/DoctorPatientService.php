<?php

namespace App\Services;

use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use App\Interfaces\Doctor\DoctorPatientServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class DoctorPatientService implements DoctorPatientServiceInterface {
    public function __construct(private readonly DoctorPatientRepositoryInterface $doctorPatientRepository)
    {}
    
    public function assignDoctorToPatient(string $patientId, string $doctorId, bool $isActive): array
    {
        DB::beginTransaction();
        
        try {
            $patient = $this->doctorPatientRepository->findPatient($patientId);
            if (!$patient) {
                DB::rollBack();
                throw new ModelNotFoundException(trans('messages.patient_not_found'));
            }
            $doctor = $this->doctorPatientRepository->findDoctor($doctorId);
            if (!$doctor) {
                DB::rollBack();
                throw new ModelNotFoundException(trans('messages.doctor_not_found'));
            }
            $isAlreadyAssigned = $this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $doctorId);
            
            if ($isAlreadyAssigned) {
                $updated = $this->doctorPatientRepository->updateDoctorPatientAssignment($patientId, $doctorId, $isActive);
                
                if (!$updated) {
                    DB::rollBack();
                    throw new Exception(trans('messages.doctor_assignment_update_failed'));
                }
                
                $message = $isActive? 'messages.doctor_assignment_reactivated': 'messages.doctor_assignment_deactivated';
            } else {
                $created = $this->doctorPatientRepository->assignDoctorToPatient($patientId, $doctorId, $isActive);
                if (!$created) {
                    DB::rollBack();
                    throw new Exception(trans('messages.doctor_assignment_failed'));
                }
                
                $message = 'messages.doctor_assignment_created';
            }
            
            DB::commit();
            return [
                'data' => ['patient_id' => $patientId,'doctor_id' => $doctorId,'is_active' => $isActive,],'message' => $message];
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function listDoctorPatients(int $doctorId,?string $search,int $perPage,int $page,?string $sortField,?string $sortDirection)
    {
        return $this->doctorPatientRepository->listDoctorPatients($doctorId,$search,$perPage,$page,$sortField,$sortDirection);
    }
    
    public function isDoctorAssignedToPatient(string $patientId, string $doctorId): bool
    {
        return $this->doctorPatientRepository->isDoctorAssignedToPatient($patientId, $doctorId);
    }
    
    public function getPatientDetails(int $patientId)
    {
        return $this->doctorPatientRepository->getPatientDetails($patientId);
    }
}