<?php

namespace App\Services;

use App\Interfaces\DocumentRepositoryInterface;
use App\Interfaces\Exam\ExamServiceInterface;
use App\Interfaces\Report\ReportServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DocumentService
{
    public function __construct(private readonly DocumentRepositoryInterface $documentRepository)
    {}
    
    public function uploadDocument(int $recordId, array $data, UploadedFile $file)
    {
    $medicalRecord = $this->documentRepository->getMedicalRecord($recordId);
    
    $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
    
    return DB::transaction(function () use ($recordId, $data, $file, $filename, $medicalRecord) {
        $filePath = $file->storeAs('documents/' . $recordId,$filename,'private');
        
        $document = $this->documentRepository->store([
            'title' => $data['title'],
            'file_path' => $filePath,
            'medical_record_id' => $recordId,
            'document_type' => $data['document_type'],
            'created_by' => $data['created_by'],
            'department_id' => $data['department_id'] ?? null,
        ]);
        
        if ($data['document_type'] === 'report') {
            $reportService = App::make(ReportServiceInterface::class);
            
            $reportService->createReport($document->id, [
                'content' => $data['content'] ,
                'diagnostic' => $data['diagnostic'] ,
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
                'type' => $data['exam']['type'] ,
                'result' => $data['exam']['result'] ,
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
}