<?php

namespace App\Interfaces;

use App\Models\Document;

interface NLPServiceInterface
{
    public function processDocument(Document $document): array;
    public function extractText(string $filePath): array;
    public function generateSummary(string $text): string;
    public function isServiceAvailable(): bool;
}