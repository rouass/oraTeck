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
            
            $medicalRecordSummary = null;
            if ($this->nlpService->isServiceAvailable()) {
                $medicalRecordSummary = $this->generateMedicalRecordSummary($medicalRecordId);
                if ($medicalRecordSummary && !str_contains($medicalRecordSummary, 'failed')) {
                    $this->updateMedicalRecordDescription($medicalRecordId, $medicalRecordSummary);
                }
            }
            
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
            $errorCount = 0;

            $pendingDocuments = Document::where('medical_record_id', $medicalRecordId)
                ->where('processing_status', 'pending')
                ->get();

            foreach ($pendingDocuments as $document) {
                    $document->update([
                        'processing_status' => 'processing',
                        'processing_error' => null
                    ]);

                    $nlpAvailable = $this->nlpService->isServiceAvailable();

                    if ($document->file_path && $nlpAvailable) {
                        try {
                            $nlpResult = $this->nlpService->processDocument($document);
                            
                                $nlpData = $nlpResult->getData(true);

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

                            } else {
                                throw new \Exception($nlpData['message'] ?? 'NLP processing failed - no success flag or data');
                            }
                            
                        } catch (\Exception $nlpException) {
                            $this->markDocumentAsSkipped($document, 'NLP processing failed: ' . $nlpException->getMessage());
                            
                            $results[] = [
                                'document_id' => $document->id,
                                'status' => 'skipped_nlp_failed',
                                'reason' => 'NLP processing failed: ' . $nlpException->getMessage()
                            ];
                        }
                        
                    } else {
                        $reason = !$document->file_path ? 'No file attached' : 'NLP service unavailable';
                        $this->markDocumentAsSkipped($document, $reason);
                        
                        $results[] = [
                            'document_id' => $document->id,
                            'status' => 'skipped',
                            'reason' => $reason
                        ];
                } 
            }

            return [
                'error_count' => $errorCount,
                'total_documents' => $pendingDocuments->count(),
                'details' => $results,
                'processing_completed_at' => now()->toISOString()
            ];

        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function markDocumentAsSkipped(Document $document, string $reason): void
    {
        $document->update([
            'processing_status' => 'completed',
            'processed_at' => time(),
            'processing_error' => "Skipped: {$reason}",
            'extracted_text' => null,
            'summary' => null
        ]);
    }

    private function generateMedicalRecordSummary(int $medicalRecordId): ?string
    {
        try {
            $documents = Document::where('medical_record_id', $medicalRecordId)
                ->where('processing_status', 'completed')
                ->whereNotNull('extracted_text')
                ->where('extracted_text', '!=', '')
                ->get();

            if ($documents->isEmpty()) {
                return null;
            }

            $combinedText = $documents->pluck('extracted_text')->join("\n\n--- Document Separator ---\n\n");
            
            if (empty(trim($combinedText))) {
                return null;
            }

            $nlpResponse = $this->nlpService->generateMedicalRecordSummary($medicalRecordId, $combinedText);
            
            if (is_object($nlpResponse) && method_exists($nlpResponse, 'getData')) {
                $responseData = $nlpResponse->getData(true);
            } else {
                $responseData = $nlpResponse;
            }
            
            if ($responseData['success'] && !empty($responseData['data']['comprehensive_summary'])) {
                return $responseData['data']['comprehensive_summary'];
            }
            
            return null;
            
        } catch (\Exception $e) {
            return null;
        }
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