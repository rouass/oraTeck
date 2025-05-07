<?php

namespace App\Repositories;

use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\DoctorRepositoryInterface;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Http\Resources\PatientDetailsResource;
use Illuminate\Support\Facades\Log;

class DoctorPatientRepository implements DoctorPatientRepositoryInterface {
    public function __construct(
        private readonly PatientRepositoryInterface $patientRepository, 
        private readonly DoctorRepositoryInterface $doctorRepository
    ) {}
    
    public function findPatient(string $patientId): ?Patient
    {
        return $this->patientRepository->findById($patientId);
    }
    
    public function findDoctor(string $doctorId): ?Doctor
    {
        return $this->doctorRepository->findById($doctorId);
    }
    
    public function isDoctorAssignedToPatient(string $patientId, string $doctorId): bool
    {
        return DB::table('doctor_patient')
            ->where('patient_id', $patientId)
            ->where('doctor_id', $doctorId)
            ->whereNull('deleted_at')
            ->exists();
    }
    
    public function assignDoctorToPatient(string $patientId, string $doctorId, bool $isActive): bool
    {
        $patient = $this->findPatient($patientId);
        $doctor = $this->findDoctor($doctorId);
        
        if (!$patient || !$doctor) {
            return false;
        }
        
        try {
            $timestamp = time();
            
            $patient->doctors()->attach($doctorId, [
                'is_active' => $isActive,
                'created_at' => $timestamp,
                'updated_at' => $timestamp
            ]);
            return true;
        } catch (Exception $e) {
            Log::error("Error attaching doctor to patient: " . $e->getMessage(), [
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    
    public function updateDoctorPatientAssignment(string $patientId, string $doctorId, bool $isActive): bool
    {
        try {
            $timestamp = time();
            
            $count = DB::table('doctor_patient')
                ->where('patient_id', $patientId)
                ->where('doctor_id', $doctorId)
                ->whereNull('deleted_at')
                ->update([
                    'is_active' => $isActive,
                    'updated_at' => $timestamp
                ]);
            
            if ($count === 0) {
                return false;
            }
            
            return true;
        } catch (Exception $e) {
            Log::error("Error updating doctor-patient assignment: " . $e->getMessage(), [
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    
    public function listDoctorPatients(int $doctorId, ?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection)
    {
        $query = Patient::with('user')->whereHas('doctors', function ($query) use ($doctorId) {
            $query->where('doctor_id', $doctorId);
        });
        
        if ($search) {
            $query->whereHas('user', function ($query) use ($search) {
                $query->where('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('last_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $sortField = $sortField ?? 'created_at';
        $sortDirection = $sortDirection ?? 'desc';
        
        $userFields = ['full_name', 'email', 'date_of_birth', 'first_name', 'last_name'];
        
        if (in_array($sortField, $userFields)) {
            if ($sortField === 'full_name') {
                $query->join('users', 'patients.user_id', '=', 'users.id')
                      ->orderBy('users.first_name', $sortDirection)
                      ->orderBy('users.last_name', $sortDirection)
                      ->select('patients.*');
            } else {
                $query->join('users', 'patients.user_id', '=', 'users.id')
                      ->orderBy('users.' . $sortField, $sortDirection)
                      ->select('patients.*');
            }
        } else {
            $query->orderBy($sortField, $sortDirection);
        }
        
        return $query->paginate($perPage, ['*'], 'page', $page);
    }
    
    public function getPatientDetails(int $patientId)
    {
        $patient = Patient::with(['user', 'hospitals', 'departments', 'allergies'])->findOrFail($patientId);
        return new PatientDetailsResource($patient);
    }
}