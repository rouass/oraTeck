<?php

namespace App\Interfaces;

interface DocumentRepositoryInterface
{
    public function store(array $data);
    public function getById(int $id);
    public function getByMedicalRecordId(int $medicalRecordId);
    public function getMedicalRecord(int $recordId);
    public function getMedicalRecordByPatientId(int $patientId);
    public function logAccess(int $documentId, int $userId): void;
}