<?php

namespace App\Interfaces;

use App\Models\Exam;
use Illuminate\Http\UploadedFile;

interface ExamServiceInterface
{
    public function createExam(int $documentId, array $examData, ?UploadedFile $file = null): Exam;
}