<?php

namespace App\Repositories\Patient;

use App\Interfaces\Patient\PatientUpdateRepositoryInterface;
use App\Models\Patient;
use App\Models\User;

class PatientUpdateRepository implements PatientUpdateRepositoryInterface 
{
    public function __construct(private readonly Patient $patient, private readonly User $user)
    {}

    public function findById(string $id)
    {
        return $this->patient->find($id);
    }

    public function isPatientInDepartment(string $patientId, int $departmentId): bool
    {
        return $this->patient->where('id', $patientId)
            ->whereHas('departments', function ($q) use ($departmentId) {
                $q->where('departments.id', $departmentId);
            })
            ->exists();
    }

    public function updateUserFields(string $userId, array $data): bool
    {
        $user = $this->user->find($userId);

        if (!$user) {
            return false;
        }

            $user->setFirstName($data['first_name']);
            $user->setLastName($data['last_name']);
            $user->setEmail($data['email']);
            $user->setPhoneNumber($data['phone_number']);
            $user->setDateOfBirth($data['date_of_birth']);
            $user->setCin($data['cin']);
            $user->setAddress($data['address']);
            $user->setCity($data['city']);
            $user->setCountry($data['country']);
            $user->setPostalCode($data['postal_code']);

        return $user->save();
    }

    public function updatePatientFields(string $patientId, array $data): bool
    {
        $patient = $this->patient->find($patientId);

        if (!$patient) {
            return false;
        }

            $patient->setGender($data['gender']);
            $patient->setMedicalRecordId($data['medical_record_id']);
            $patient->setAccessKey($data['access_key']);
            $patient->setEmergencyContactName($data['emergency_contact_name']);
            $patient->setEmergencyContactPhone($data['emergency_contact_phone']);
            $patient->setUserId($data['user_id']);

        return $patient->save();
    }

    public function getFullPatientProfile(string $id): array
    {
        $patient = $this->patient->with(['user','medicalRecord','allergies','hospitals:id,name','departments:id,name','doctors' => function ($q) {    $q->with('user:id,first_name,last_name');}])
        ->find($id);

        if (!$patient) {
            return [];
        }

        return [
            'id' => $patient->getId(),
            'user' => [
                'id' => $patient->getUserId(),
                'first_name' => $patient->user?->getFirstName(),
                'last_name' => $patient->user?->getLastName(),
                'email' => $patient->user?->getEmail(),
                'phone_number' => $patient->user?->getPhoneNumber(),
                'date_of_birth' => $patient->user?->getDateOfBirth(),
            ],
            'gender' => $patient->getGender(),
            'blood_group' => $patient->getBloodGroup(),
            'emergency_contact_name' => $patient->getEmergencyContactName(),
            'emergency_contact_phone' => $patient->getEmergencyContactPhone(),
            'medical_record' => $patient->medicalRecord,
            'allergies' => $patient->allergies,
            'hospitals' => $patient->hospitals,
            'departments' => $patient->departments,
            'doctors' => $patient->doctors->map(function ($doctor) {
                return [
                    'id' => $doctor->getId(),
                    'name' => $doctor->user->getFirstName() . ' ' . $doctor->user->getLastName(),
                    'is_active' => $doctor->pivot->is_active
                ];
            }),
            'access_key' => $patient->getAccessKey(),
            'access_key_expiry' => $patient->getAccessKeyExpiry(),
        ];
    }
}