<?php
namespace App\Interfaces\Document;

interface DocumentRepositoryInterface 
{
    public function store(array $data);
    public function getById(int $id);
    public function getByMedicalRecordId(int $medicalRecordId, ?string $documentType, int $perPage);
    public function getMedicalRecordByPatientId(int $patientId);
    public function logAccess(int $documentId, int $userId): void;
}