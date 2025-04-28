<?php

namespace App\Interfaces\Doctor;

use App\Models\MedicalRecord;
use App\Models\Document;

interface PatientMedicalRecordRepositoryInterface
{
    public function getMedicalRecord(int $patientId, int $doctorId): ?MedicalRecord;
    public function getDocuments(int $medicalRecordId, ?string $documentType, int $perPage);
    public function getDocument(int $documentId): ?Document;
    public function canDoctorAccessDocument(int $doctorId, int $documentId): bool;
    public function canDoctorAccessMedicalRecord(int $doctorId, int $medicalRecordId): bool;

}