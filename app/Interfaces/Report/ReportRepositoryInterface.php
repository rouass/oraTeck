<?php

namespace App\Interfaces\Report;

use App\Models\Document;
use App\Models\Report;
use Illuminate\Http\UploadedFile;

interface ReportRepositoryInterface
{
    public function createReport(Document $document, array $reportData, ?UploadedFile $file = null): Report;
    public function findDocument(int $documentId): ?Document;
}