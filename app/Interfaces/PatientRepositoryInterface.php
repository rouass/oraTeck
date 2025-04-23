<?php

namespace App\Interfaces;

use App\Models\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

interface PatientRepositoryInterface
{
    public function getUserMedicalRecordAndAllergies(string $id): Patient;
    public function listPatients(?string $search,int $perPage,int $page,?string $sortField,?string $sortDirection): LengthAwarePaginator;
    public function create(array $data);
    public function findById(int $id);
    public function findByAccessKey(string $accessKey);
    public function getGeneralInfoById(int $id);
    public function getHospitalRegistrationsById(int $patientId);
    public function generateAccessKey(int $patientId): string;
    public function validateAccessKey(string $accessKey): bool;
}