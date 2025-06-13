<?php

namespace App\Services;

use App\Models\MedicalRecord;
use App\Models\Document;
use App\Services\NLPService;
use Illuminate\Support\Facades\DB;

class DocumentProcessor
{
    private NLPService $nlpService;

    public function __construct(NLPService $nlpService)
    {
        $this->nlpService = $nlpService;
    }

    public function processAllPendingDocuments(int $medicalRecordId): array
    {
        try {
            DB::beginTransaction();
            
            $processingResults = $this->performDocumentProcessing($medicalRecordId);
            
            $medicalRecordSummary = $this->generateMedicalRecordSummary($medicalRecordId);
            
            $this->updateMedicalRecordDescription($medicalRecordId, $medicalRecordSummary);
            
            DB::commit();
            
            return [
                'success' => true,
                'data' => [
                    'processing_results' => $processingResults,
                    'medical_record_summary' => $medicalRecordSummary
                ]
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    private function performDocumentProcessing(int $medicalRecordId): array
    {
        try {
            $results = [];
            $processedCount = 0;
            $errorCount = 0;

            $pendingDocuments = Document::where('medical_record_id', $medicalRecordId)
                ->where('processing_status', 'pending')
                ->get();

            foreach ($pendingDocuments as $document) {
                try { 
                    $document->update([
                        'processing_status' => 'processing',
                        'processing_error' => null
                    ]);

                    $nlpAvailable = $this->nlpService->isServiceAvailable();

                    if ($document->file_path && $nlpAvailable) {
                        try {
                            $nlpResult = $this->nlpService->processDocument($document);
                            
                            if (is_object($nlpResult) && method_exists($nlpResult, 'getData')) {
                                $nlpData = $nlpResult->getData(true);
                            } else {
                                $nlpData = $nlpResult;
                            }

                            if ($nlpData['success'] && isset($nlpData['data'])) {
                                $document->update([
                                    'extracted_text' => $nlpData['data']['extracted_text'] ?? null,
                                    'summary' => $nlpData['data']['summary'] ?? null,
                                    'medical_entities' => json_encode($nlpData['data']['medical_entities'] ?? []),
                                    'nlp_metadata' => json_encode($nlpData['data']['metadata'] ?? []),
                                    'processing_status' => 'completed',
                                    'processed_at' => time(),
                                    'processing_error' => null
                                ]);

                                $results[] = [
                                    'document_id' => $document->id,
                                    'status' => 'success',
                                    'extracted_text_length' => strlen($nlpData['data']['extracted_text'] ?? ''),
                                    'summary_length' => strlen($nlpData['data']['summary'] ?? ''),
                                    'entities_count' => count($nlpData['data']['medical_entities'] ?? [])
                                ];

                                $processedCount++;
                            } else {
                                throw new \Exception($nlpData['message'] ?? 'NLP processing failed - no success flag or data');
                            }
                            
                        } catch (\Exception $nlpException) {
                            $this->processDocumentWithoutNLP($document);
                            $processedCount++;
                            
                            $results[] = [
                                'document_id' => $document->id,
                                'status' => 'processed_without_nlp',
                                'reason' => 'NLP processing failed: ' . $nlpException->getMessage()
                            ];
                        }
                        
                    } else {
                        $reason = !$document->file_path ? 'No file attached' : 'NLP service unavailable';
                        
                        $this->processDocumentWithoutNLP($document);
                        $processedCount++;
                        
                        $results[] = [
                            'document_id' => $document->id,
                            'status' => 'processed_without_nlp',
                            'reason' => $reason
                        ];
                    }

                } catch (\Exception $e) {
                    $errorCount++;
                    
                    $document->update([
                        'processing_status' => 'failed',
                        'processing_error' => $e->getMessage(),
                        'processed_at' => time(),
                    ]);

                    $results[] = [
                        'document_id' => $document->id,
                        'status' => 'error',
                        'error' => $e->getMessage()
                    ];
                }
            }

            return [
                'processed_count' => $processedCount,
                'error_count' => $errorCount,
                'total_documents' => $pendingDocuments->count(),
                'details' => $results,
                'processing_completed_at' => now()->toISOString()
            ];

        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function processDocumentWithoutNLP(Document $document): void
    {
        $extractedText = '';
        $summary = '';

        try {
            if ($document->document_type === 'report' && $document->report) {
                $reportData = [];
                if ($document->report->content) {
                    $reportData[] = $document->report->content;
                }
                if ($document->report->diagnostic) {
                    $reportData[] = "Diagnostic: " . $document->report->diagnostic;
                }
                $extractedText = implode(' | ', array_filter($reportData));
                $summary = $document->report->diagnostic ?: 'Report submitted';
            }

            if ($document->document_type === 'exam' && $document->exam) {
                $examData = [];
                if ($document->exam->type) {
                    $examData[] = "Exam Type: " . $document->exam->type;
                }
                if ($document->exam->result) {
                    $examData[] = "Result: " . $document->exam->result;
                }
                if ($document->exam->notes) {
                    $examData[] = "Notes: " . $document->exam->notes;
                }
                $extractedText = implode(' | ', array_filter($examData));
                $summary = $document->exam->result ?: 'Exam completed';
            }

            if (empty($extractedText) && empty($summary)) {
                $extractedText = $document->title ?: 'Document processed';
                $summary = 'Document processed without specific content';
            }

            $document->update([
                'extracted_text' => $extractedText ?: null,
                'summary' => $summary ?: null,
                'processing_status' => 'completed',
                'processed_at' => time(),
                'processing_error' => null
            ]);
            
        } catch (\Exception $e) {
            $document->update([
                'extracted_text' => 'Processing completed with limited data',
                'summary' => 'Document processed',
                'processing_status' => 'completed',
                'processed_at' => time(),
                'processing_error' => null
            ]);
        }
    }

    private function generateMedicalRecordSummary(int $medicalRecordId): string
    {
        try {
            $medicalRecord = MedicalRecord::with(['documents.report', 'documents.exam'])->findOrFail($medicalRecordId);
            
            $combinedText = $this->combineDocumentContent($medicalRecord);
            
            if (empty(trim($combinedText))) {
                return 'No content available for summarization';
            }

            $nlpAvailable = $this->nlpService->isServiceAvailable();

            if ($nlpAvailable) {
                    $nlpResponse = $this->nlpService->generateMedicalRecordSummary(
                        $combinedText, 
                        $medicalRecordId, 
                        300
                    );
                    
                    if (is_object($nlpResponse) && method_exists($nlpResponse, 'getData')) {
                        $responseData = $nlpResponse->getData(true);
                    } else {
                        $responseData = $nlpResponse;
                    }
                    
                    if ($responseData['success'] && !empty($responseData['data']['comprehensive_summary'])) {
                        return $responseData['data']['comprehensive_summary'];
                    }
                    
            }
            
            return $this->generateFallbackSummary($medicalRecord);
            
        } catch (\Exception $e) {
            return 'Summary generation failed: ' . $e->getMessage();
        }
    }

    private function combineDocumentContent(MedicalRecord $medicalRecord): string
    {
        $contentParts = [];
        
        foreach ($medicalRecord->documents as $document) {
            $documentContent = [];
            
            if (!empty($document->title)) {
                $documentContent[] = "Document: " . $document->title;
            }
            
            if ($document->document_type === 'report' && $document->report) {
                if (!empty($document->report->content)) {
                    $documentContent[] = "Content: " . $document->report->content;
                }
                if (!empty($document->report->diagnostic)) {
                    $documentContent[] = "Diagnostic: " . $document->report->diagnostic;
                }
            }
            
            if ($document->document_type === 'exam' && $document->exam) {
                if (!empty($document->exam->type)) {
                    $documentContent[] = "Exam Type: " . $document->exam->type;
                }
                if (!empty($document->exam->result)) {
                    $documentContent[] = "Result: " . $document->exam->result;
                }
                if (!empty($document->exam->notes)) {
                    $documentContent[] = "Notes: " . $document->exam->notes;
                }
            }
            
            if (!empty($document->extracted_text)) {
                $documentContent[] = "Extracted: " . $document->extracted_text;
            }
            
            if (!empty($documentContent)) {
                $contentParts[] = implode(' | ', $documentContent);
            }
        }
        
        return implode(' --- ', array_filter($contentParts));
    }

    private function generateFallbackSummary(MedicalRecord $medicalRecord): string
    {
        $summaryParts = [];
        
        foreach ($medicalRecord->documents as $document) {
            if ($document->document_type === 'report' && $document->report) {
                if (!empty($document->report->diagnostic)) {
                    $summaryParts[] = "Report: " . $document->report->diagnostic;
                }
            }
            if ($document->document_type === 'exam' && $document->exam) {
                if (!empty($document->exam->result)) {
                    $summaryParts[] = "Exam ({$document->exam->type}): " . $document->exam->result;
                }
            }
        }
        
        return !empty($summaryParts) ? implode('; ', $summaryParts) : 'Medical record processed - no specific diagnostics available';
    }

    private function updateMedicalRecordDescription(int $medicalRecordId, string $summary): void
    {
        try {
            $updated = MedicalRecord::where('id', $medicalRecordId)
                ->update([
                    'description_summarization' => $summary,
                    'updated_at' => now()->timestamp
                ]);
            
            if (!$updated) {
                throw new \Exception("Failed to update medical record description for ID: {$medicalRecordId}");
            }
            
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getProcessingStatus(int $medicalRecordId): array
    {
        try {
            $status = $this->checkProcessingStatus($medicalRecordId);
            
            return [
                'success' => true,
                'data' => $status
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    private function checkProcessingStatus(int $medicalRecordId): array
    {
        $totalDocuments = Document::where('medical_record_id', $medicalRecordId)->count();
        $completedDocuments = Document::where('medical_record_id', $medicalRecordId)
            ->where('processing_status', 'completed')
            ->count();
        $processingDocuments = Document::where('medical_record_id', $medicalRecordId)
            ->where('processing_status', 'processing')
            ->count();
        $failedDocuments = Document::where('medical_record_id', $medicalRecordId)
            ->where('processing_status', 'failed')
            ->count();

        $progress = $totalDocuments > 0 ? ($completedDocuments / $totalDocuments) * 100 : 100;
        
        $status = 'completed';
        if ($processingDocuments > 0) {
            $status = 'processing';
        } elseif ($failedDocuments > 0 && $completedDocuments === 0) {
            $status = 'failed';
        } elseif ($failedDocuments > 0) {
            $status = 'partial';
        }

        return [
            'status' => $status,
            'progress' => round($progress, 2),
            'total_documents' => $totalDocuments,
            'completed_documents' => $completedDocuments,
            'processing_documents' => $processingDocuments,
            'failed_documents' => $failedDocuments,
            'last_updated' => now()->toISOString()
        ];
    }
}