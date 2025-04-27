<?php

namespace App\Interfaces;

interface DocumentViewInterface
{
    public function streamDocument(int $id);
    public function logDocumentAccess(int $documentId, int $userId);
}