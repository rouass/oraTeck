<?php

namespace App\Repositories;

use App\Interfaces\DoctorRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\DoctorPatientRepositoryInterface;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Exception;

class DoctorPatientRepository implements DoctorPatientRepositoryInterface {
    public function __construct(private readonly PatientRepositoryInterface $patientRepository,private readonly DoctorRepositoryInterface $doctorRepository)
    {}
    
    public function findPatient(string $patientId): ?Patient
    {
        $patient = $this->patientRepository->findById($patientId);
        return $patient;
    }
    
    public function findDoctor(string $doctorId): ?Doctor
    {
        $doctor = $this->doctorRepository->findById($doctorId);
        return $doctor;
    }
    
    public function isDoctorAssignedToPatient(string $patientId, string $doctorId): bool
    {
        $exists = DB::table('doctor_patient')
            ->where('patient_id', $patientId)
            ->where('doctor_id', $doctorId)
            ->whereNull('deleted_at')
            ->exists();

            return $exists;
    }
    
    public function assignDoctorToPatient(string $patientId, string $doctorId, bool $isActive): bool
    {
        $patient = $this->findPatient($patientId);
        $doctor = $this->findDoctor($doctorId);
        
        if (!$patient || !$doctor) {
            return false;
        }
        
        try {
            $patient->doctors()->attach($doctorId, [
                'is_active' => $isActive,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function updateDoctorPatientAssignment(string $patientId, string $doctorId, bool $isActive): bool
    {
        $patient = $this->findPatient($patientId);
        
        if (!$patient) {
            return false;
        }
        
        try {
            $affected = $patient->doctors()->updateExistingPivot($doctorId, [
                'is_active' => $isActive,
            ]);

            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}