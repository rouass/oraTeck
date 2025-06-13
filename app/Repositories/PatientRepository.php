<?php

namespace App\Repositories;

use App\Interfaces\PatientRepositoryInterface;
use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use App\Models\DepartmentPatient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PatientRepository implements PatientRepositoryInterface {
    
    public function __construct(
        private Patient $patient, 
        private User $user,
        private DepartmentPatient $departmentPatient
    ) {}
    
    public function getUserMedicalRecordAndAllergies(string $id): Patient
    {
        return Patient::with(['user', 'medicalRecord', 'allergies'])
            ->findOrFail($id);
    }
    
    public function listPatients(?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection): LengthAwarePaginator
    {
        return Patient::with('user')
            ->search($search)
            ->sort($sortField, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);
    }
    
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $cin = $data['cin'] ?? null;
            $user = new $this->user;
            $user->setFirstName($data['first_name']);
            $user->setLastName($data['last_name']);
            $user->setEmail($data['email']);
            $user->setPassword( $data['phone_number'])->hash;
            $user->setDateOfBirth($data['date_of_birth']);
            $user->setPhoneNumber($data['phone_number']);
            $user->role = $data['role'] ?? config('constants.roles.patient');
            $user->save();
            
            $patient = new $this->patient;
            $patient->setUserId($user->id);
            $patient->setGender($data['gender']);
            $patient->setBloodGroup($data['blood_group']);
            $patient->emergency_contact_name = $data['emergency_contact_name'];
            $patient->emergency_contact_phone = $data['emergency_contact_phone'];
            if ($cin) {
                $patient->setCin($cin);
            }
            $patient->password_changed = 0;
            $patient->generateAccessKey();
            $patient->save();
            
            return $patient;
        });
    }
    
    public function updatePassword(int $patientId, string $newPassword): bool
    {
        $patient = $this->findById($patientId);
        if (!$patient) {
            return false;
        }
        
        $user = $patient->user;
        $user->password = Hash::make($newPassword);
        $user->save();
        
        $patient->password_changed = true;
        $patient->save();
        
        return true;
    }
    
    public function createMedicalRecord(int $patientId, int $hospitalId, ?int $assistantId, string $description = 'Initial registration'): MedicalRecord
    {
        $medicalRecord = new MedicalRecord();
        $medicalRecord->patient_id = $patientId;
        $medicalRecord->hospital_id = $hospitalId;
        $medicalRecord->created_by= $assistantId;
        $medicalRecord->description_summarization = $description;
        $medicalRecord->save();
        
        return $medicalRecord;
    }
    
    public function updatePatientMedicalRecordId(int $patientId, int $medicalRecordId): Patient
    {
        $patient = $this->findById($patientId);
        $patient->medical_record_id = $medicalRecordId;
        $patient->save();
        
        return $patient;
    }
    
    public function findById(int $id): Patient
    {
        return $this->patient->with('user')->findOrFail($id);
    }
    
    public function findByAccessKey(string $accessKey): ?Patient
    {
        return $this->patient->byAccessKey($accessKey)->with('user')->first();
    }

    public function registerToHospital(int $patientId, int $hospitalId): bool
    {
        $patient = $this->findById($patientId);
        
        if (!$patient) {
            return false;
        }

        $patient->hospitals()->attach($hospitalId);
        
        return true;
    }

    public function getHospitalRegistrationsById(int $patientId)
    {
        $patient = $this->patient->where('id', $patientId)
            ->with(['hospitals' => function($query) {
                $query->select(['hospitals.id', 'hospitals.name']);
            }])
            ->first(['id', 'user_id']);
            
        return $patient;
    }
    
    public function generateAccessKey(int $patientId): string
    {
        $patient = $this->findById($patientId);
        if(!$patient){
            throw new \Exception(trans('messages.patient.not_found'));
        }
        return $patient->generateAccessKey();
    }

    public function validateAccessKey(string $accessKey, ?int $patientId = null): bool
    {
        $query = $this->patient->where('access_key', $accessKey);
        
        if ($patientId !== null) {
            $query->where('id', $patientId);
        }
        
        return $query->exists();
    }
    
    public function isPatientInDepartment(int $patientId, int $departmentId): bool
    {
        return $this->departmentPatient
            ->where('patient_id', $patientId)
            ->where('department_id', $departmentId)
            ->exists();
    }
    
    public function needsPasswordChange(int $patientId): bool
    {
        $patient = $this->findById($patientId);
        return !$patient->password_changed;
    }
}