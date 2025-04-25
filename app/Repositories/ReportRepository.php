<?php

namespace App\Repositories;

use App\Interfaces\Report\ReportRepositoryInterface;
use App\Models\Document;
use App\Models\Report;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportRepository implements ReportRepositoryInterface
{
    public function findDocument(int $documentId): ?Document
    {
        return Document::find($documentId);
    }
    public function createReport(Document $document, array $reportData, ?UploadedFile $file = null): Report
    {
        if ($file) {
            $filePath = $file->store('reports/' . $document->id, 'public');
            $reportData['file_path'] = $filePath;
        }
        
        $report = new Report($reportData);
        $report->document()->associate($document);
        $report->save();
        
        return $report;
    }
}