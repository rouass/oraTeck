<?php

namespace App\Services;

use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Mail\PatientAccessKeyMail;
use Illuminate\Support\Facades\Mail;

class PatientService
{
    protected $patientRepository;
    protected $departmentPatientRepository;
    
    public function __construct(
        PatientRepositoryInterface $patientRepository,
        DepartmentPatientRepositoryInterface $departmentPatientRepository
    )
    {
        $this->patientRepository = $patientRepository;
        $this->departmentPatientRepository = $departmentPatientRepository;
    }

    public function createPatient(string $first_name, string $last_name, string $email, string $date_of_birth, string $phone_number, ?string $gender, ?string $blood_group, ?string $emergency_contact_name, ?string $emergency_contact_phone, int $hospital_id, int $department_id, ?int $assistant_id, ?string $cin = null): Patient {
    try {
        DB::beginTransaction();
        
        $patient = $this->patientRepository->create([
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'date_of_birth' => $date_of_birth,
            'phone_number' => $phone_number,
            'gender' => $gender,
            'blood_group' => $blood_group,
            'emergency_contact_name' => $emergency_contact_name,
            'emergency_contact_phone' => $emergency_contact_phone,
            'cin' => $cin,
        ]);
        
        $this->patientRepository->registerToHospital($patient->id, $hospital_id);
        
        $this->departmentPatientRepository->registerPatientToDepartment($patient->id, $department_id);
        
        $medicalRecord = $this->patientRepository->createMedicalRecord(
            $patient->id,
            $hospital_id,
            $assistant_id,
            'Inscription initiale'
        );
        
        $patient = $this->patientRepository->updatePatientMedicalRecordId($patient->id, $medicalRecord->id);
        
        $accessKey = $patient->generateAccessKey();
        
        Mail::to($email)->send(new PatientAccessKeyMail($patient, $accessKey));
        DB::commit();
        
        return $this->patientRepository->getUserMedicalRecordAndAllergies($patient->id);
    } catch (Exception $e) {
        DB::rollBack();
        throw $e;
    }
}
    
    public function updatePassword(int $patientId, string $newPassword): bool
    {
        return $this->patientRepository->updatePassword($patientId, $newPassword);
    }
    
    public function needsPasswordChange(int $patientId): bool
    {
        return $this->patientRepository->needsPasswordChange($patientId);
    }
    
    public function getPatientDetails(int $patientId): Patient
    {
        return $this->patientRepository->getUserMedicalRecordAndAllergies($patientId);
    }
    
    public function listPatients(?string $search, int $perPage, int $page, ?string $sortField, ?string $sortDirection): LengthAwarePaginator
    {
        return $this->patientRepository->listPatients($search, $perPage, $page, $sortField, $sortDirection);
    }

    public function registerPatientToHospital(int $patientId, int $hospitalId): array
    {
        $patient = $this->patientRepository->findById($patientId);
        $result = $this->patientRepository->registerToHospital($patientId, $hospitalId);
        
        if (!$result) {
            throw new Exception(trans('messages.patient.registration_failed'));
        }
        
        return [
            'patient_id' => $patientId,
            'hospital_id' => $hospitalId,
        ];
    }
    
    public function generateAccessKey(int $patientId): string
    {
        return $this->patientRepository->generateAccessKey($patientId);
    }
    
    public function validateAccessKey(string $accessKey, ?int $patientId = null): array
    {
        $isValid = $this->patientRepository->validateAccessKey($accessKey, $patientId);
        
        return [
            'valid' => $isValid,
            'access_key' => $accessKey,
            'patient_id' => $patientId
        ];
    }
    
    public function isPatientInDepartment(int $patientId, int $departmentId): bool
    {
        return $this->patientRepository->isPatientInDepartment($patientId, $departmentId);
    }

    public function getHospitalRegistrations(int $patientId)
    {
        return $this->patientRepository->getHospitalRegistrationsById($patientId);
    }
}