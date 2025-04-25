<?php

namespace App\Interfaces\Exam;

use App\Models\Document;
use App\Models\Exam;
use Illuminate\Http\UploadedFile;

interface ExamRepositoryInterface
{
    public function createExam(Document $document, array $examData, ?UploadedFile $file = null): Exam;
    public function findDocument(int $documentId): ?Document;
}