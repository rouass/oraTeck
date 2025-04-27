<?php

namespace App\Services;

use App\Interfaces\DocumentRepositoryInterface;
use App\Interfaces\DocumentViewInterface;
use App\Interfaces\Exam\ExamServiceInterface;
use App\Interfaces\Report\ReportServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DocumentService implements DocumentViewInterface
{
    public function __construct(private readonly DocumentRepositoryInterface $documentRepository)
    {}
    
    public function uploadDocument(int $recordId, array $data, UploadedFile $file)
    {
        $medicalRecord = $this->documentRepository->getMedicalRecord($recordId);
        
        $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
        
        return DB::transaction(function () use ($recordId, $data, $file, $filename, $medicalRecord) {
            $filePath = $file->storeAs('documents/' . $recordId, $filename, 'private');
            
            $document = $this->documentRepository->store([
                'title' => $data['title'],
                'file_path' => $filePath,
                'medical_record_id' => $recordId,
                'document_type' => $data['document_type'],
                'created_by' => $data['created_by'],
                'department_id' => $data['department_id'],
            ]);
            
            if ($data['document_type'] === 'report') {
                $reportService = App::make(ReportServiceInterface::class);
                
                $reportService->createReport($document->id, [
                    'content' => $data['content'],
                    'diagnostic' => $data['diagnostic'],
                    'doctor_id' => $data['created_by'],
                    'patient_id' => $medicalRecord->patient_id,
                    'department_id' => $data['department_id'] ?? null,
                    'consultation_date' => isset($data['report']['consultation_date']) ?
                                          $data['report']['consultation_date'] :
                                          Carbon::now()->timestamp,
                    'period' => $data['report']['period'] ?? null,
                ]);
                
                $document->load('report');
            } elseif ($data['document_type'] === 'exam') {
                $examService = App::make(ExamServiceInterface::class);
                
                $examService->createExam($document->id, [
                    'type' => $data['exam']['type'],
                    'result' => $data['exam']['result'],
                    'doctor_id' => $data['created_by'],
                    'performed_at' => $data['exam']['performed_at'] ?? now(),
                    'notes' => $data['exam']['notes'] ?? null,
                    'patient_id' => $medicalRecord->patient_id ?? null,
                ]);
                
                $document->load('exam');
            }
            
            return $document;
        });
    }

    public function streamDocument(int $id): StreamedResponse
    {
        $document = $this->documentRepository->getById($id);
        
        if (!Storage::disk('private')->exists($document->file_path)) {
            $directory = dirname($document->file_path);
            $fileName = basename($document->file_path);
            
            $baseNameParts = explode('_', $fileName, 2);
            $baseName = count($baseNameParts) > 1 ? $baseNameParts[1] : $fileName;
            
            $files = Storage::disk('private')->files($directory);
            
            $matchingFile = null;
            foreach ($files as $file) {
                if (Str::endsWith($file, $baseName)) {
                    $matchingFile = $file;
                    break;
                }
            }
            
            if (!$matchingFile) {
                throw new ModelNotFoundException(trans('messages.document_file_not_found'));
            }
            
            $document->file_path = $matchingFile;
            $document->save();
        }
        
        $userId = Auth::id();
        if ($userId) {
            $this->logDocumentAccess($document->id, $userId);
        }
        
        $mimeType = Storage::disk('private')->mimeType($document->file_path);
        
        return Storage::disk('private')->response($document->file_path, $document->title, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $document->title . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
    
    public function logDocumentAccess(int $documentId, ?int $userId = null): void
    {
        if ($userId) {
            $this->documentRepository->logAccess($documentId, $userId);
        }
    }
}