<?php

namespace App\Interfaces;

use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Pagination\LengthAwarePaginator;

interface PatientRepositoryInterface {
    public function getUserMedicalRecordAndAllergies(string $id): Patient;
    public function listPatients(?string $search,int $perPage,int $page,?string $sortField,?string $sortDirection): LengthAwarePaginator;
    public function create(array $data);
    public function createMedicalRecord(int $patientId, int $hospitalId, int $assistantId,string $description): MedicalRecord;
    public function updatePatientMedicalRecordId(int $patientId, int $medicalRecordId): Patient;
    public function findById(int $id): Patient;
    public function findByAccessKey(string $accessKey): ?Patient;
    public function registerToHospital(int $patientId, int $hospitalId): bool;
    public function getHospitalRegistrationsById(int $patientId);
    public function generateAccessKey(int $patientId): string;
    public function validateAccessKey(string $accessKey, ?int $patientId = null): bool;
    public function isPatientInDepartment(int $patientId, int $departmentId): bool;
}