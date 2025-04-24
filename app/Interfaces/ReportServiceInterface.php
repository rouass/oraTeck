<?php

namespace App\Interfaces;

use App\Models\Report;
use Illuminate\Http\UploadedFile;

interface ReportServiceInterface
{
    public function createReport(int $documentId, array $reportData, ?UploadedFile $file = null): Report;
}