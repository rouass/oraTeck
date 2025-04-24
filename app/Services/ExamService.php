<?php

namespace App\Services;

use App\Interfaces\ExamRepositoryInterface;
use App\Interfaces\ExamServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use \App\Models\Exam;

class ExamService implements ExamServiceInterface 
{
    public function __construct(private readonly ExamRepositoryInterface $examRepository)
    {}
    
    public function createExam(int $documentId, array $examData, ?UploadedFile $file = null): Exam
    {
        $document = $this->examRepository->findDocument($documentId);
                
        if (!$document) {
            throw new ModelNotFoundException(trans("messages.document_not_found"));
        }

        return $this->examRepository->createExam($document, $examData, $file);
    }
}