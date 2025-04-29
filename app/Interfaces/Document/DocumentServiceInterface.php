<?php

namespace App\Interfaces\Document;

interface DocumentServiceInterface 
{
    public function getDocuments(int $patientId, int $userId, string $userType, ?string $documentType = null, int $perPage): array;
    public function getDocument(int $documentId, int $userId, string $userType): array;
    public function streamDocument(int $documentId, int $userId, string $userType);
}