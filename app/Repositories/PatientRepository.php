<?php

namespace App\Repositories;

use App\Interfaces\PatientRepositoryInterface;
use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PatientRepository implements PatientRepositoryInterface {
    
    public function __construct(private Patient $patient, private User $user)
    {}
    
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
            $password = $data['password'] ?? generateRandom(10);
            
            $user = new $this->user;
            $user->setFirstName($data['first_name']);
            $user->setLastName($data['last_name']);
            $user->setEmail($data['email']);
            $user->password = makePasswordHash($password); 
            $user->setDateOfBirth($data['date_of_birth']);
            $user->setPhoneNumber($data['phone_number']);
            $user->role = config('constants.roles.assistant');
            $user->save();
            
            $patient = new $this->patient;
                $patient->setUserId($user->id);
                $patient->setGender($data['gender']);
                $patient->setBloodGroup($data['blood_group']);
                $patient->emergency_contact_name = $data['emergency_contact_name'];
                $patient->emergency_contact_phone = $data['emergency_contact_phone'];
            $patient->save();
            
            $patient->generateAccessKey();
            
            return $patient;
        });
    }
    
    public function createMedicalRecord(int $patientId, int $hospitalId, ?int $doctorId, string $description = 'Initial registration')
    {
        $medicalRecord = new MedicalRecord();
        $medicalRecord->patient_id = $patientId;
        $medicalRecord->hospital_id = $hospitalId;
        $medicalRecord->description_summarization = $description;
        $medicalRecord->save();
        
        return $medicalRecord;
    }
    
    public function updatePatientMedicalRecordId(int $patientId, int $medicalRecordId)
    {
        $patient = $this->findById($patientId);
        $patient->medical_record_id = $medicalRecordId;
        $patient->save();
        
        return $patient;
    }
    
    public function findById(int $id)
    {
        return $this->patient->with('user')->findOrFail($id);
    }
    
    public function findByAccessKey(string $accessKey)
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

    public function getGeneralInfoById(int $id)
    {
        $patient = $this->patient->select(['id', 'user_id', 'gender', 'blood_group', 'emergency_contact_name', 'emergency_contact_phone'])
        ->where('id', $id)
        ->with(['user:id,first_name,last_name,email,phone_number'])
        ->first();
            
        return $patient;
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
            return false;
        }
        return $patient->generateAccessKey();
    }

    public function validateAccessKey(string $accessKey): bool
    {
        $patient = $this->findByAccessKey($accessKey);
        return $patient !== null;
    }
}
