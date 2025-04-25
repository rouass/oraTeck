<?php

namespace App\Repositories;

use App\Interfaces\Exam\ExamRepositoryInterface;
use App\Models\Document;
use App\Models\Exam;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ExamRepository implements ExamRepositoryInterface
{

    public function findDocument(int $documentId): ?Document
    {
        return Document::find($documentId);
    }

    public function createExam(Document $document, array $examData, ?UploadedFile $file = null): Exam
    {
        if ($file) {
            $filePath = $file->store('exams/' . $document->id, 'public');
            $examData['file_path'] = $filePath;
        }
        
        $exam = new Exam($examData);
        $exam->document()->associate($document);
        $exam->save();
        
        return $exam;
    }
}