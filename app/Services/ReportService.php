<?php

namespace App\Services;

use App\Interfaces\Report\ReportRepositoryInterface;
use App\Interfaces\Report\ReportServiceInterface;
use App\Models\Report;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;

class ReportService implements ReportServiceInterface
{
    public function __construct(private readonly ReportRepositoryInterface $reportRepository)
    {}

    public function createReport(int $documentId, array $reportData, ?UploadedFile $file = null): Report
    {
        $document = $this->reportRepository->findDocument($documentId);
        
        if (!$document) {
            throw new ModelNotFoundException(trans('messages.document_not_found'));
        }
        
        return $this->reportRepository->createReport($document, $reportData, $file);
    }
}