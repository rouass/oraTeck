<?php

namespace App\Interfaces\Doctor;

interface PatientMedicalRecordServiceInterface
{
    public function getMedicalRecord(int $patientId, int $doctorId): array;
    public function getDocuments(int $patientId, int $doctorId, ?string $documentType, int $perPage): array;
    public function getDocument(int $documentId, int $doctorId): array;
}