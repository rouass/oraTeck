<?php

namespace App\Interfaces;

use App\Models\Document;
use Illuminate\Http\JsonResponse;

interface NLPServiceInterface
{
    public function processDocument(Document $document): JsonResponse;
    public function generateSummary(string $text,int $maxLength = 150): array;
    public function isServiceAvailable(): bool;
}