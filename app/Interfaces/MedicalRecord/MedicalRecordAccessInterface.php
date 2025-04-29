<?php

namespace App\Interfaces\MedicalRecord;

interface MedicalRecordAccessInterface 
{
    public function canAccessMedicalRecord(int $userId, int $medicalRecordId, string $userType): bool;
    public function canAccessDocument(int $userId, int $documentId, string $userType): bool;
    public function canAccessPatient(int $patientId, int $userId, string $userType): bool;
    public function getMedicalRecord(int $patientId, ?int $userId, string $userType): ?object;
}