<?php

namespace App\Services;

use App\Models\Document;
use App\Models\MedicalRecord;
use App\Services\NLPService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class DocumentProcessor
{
    public function __construct(private readonly NLPService $nlpService)
    {}

    public function processDocument(Document $document)
    {
        if (!$document->file_path || $document->processing_status === 'completed') {
            return ApiResponseClass::sendResponse(['document' => $document], trans('messages.document_already_processed'), Response::HTTP_OK, true);
        }

        if (!$this->nlpService->isServiceAvailable()) {
            $document->update([
                'processing_status' => 'failed',
                'processing_error' => 'NLP service not available'
            ]);
            return ApiResponseClass::sendResponse(null, trans('messages.nlp_service_unavailable'), Response::HTTP_SERVICE_UNAVAILABLE, false);
        }

        try {
            $document->update(['processing_status' => 'processing']);

            $result = $this->nlpService->processDocument($document);

            $document->update([
                'processing_status' => 'completed',
                'extracted_text' => $result['extracted_text'] ?? null,
                'summary' => $result['summary'] ?? null,
                'medical_entities' => $result['medical_entities'] ? json_encode($result['medical_entities']) : null,
                'processing_error' => null,
                'processed_at' => now()
            ]);

            return ApiResponseClass::sendResponse(['document' => $document->fresh()], trans('messages.document_processed_successfully'), Response::HTTP_OK, true);

        } catch (\Exception $e) {
            $document->update([
                'processing_status' => 'failed',
                'processing_error' => $e->getMessage()
            ]);

            return ApiResponseClass::throwError($e, trans('messages.document_processing_failed'));
        }
    }

    public function processAllPendingDocuments(int $medicalRecordId)
    {
        try {
            $pendingDocuments = Document::where('medical_record_id', $medicalRecordId)
                ->whereIn('processing_status', ['pending', 'failed'])
                ->whereNotNull('file_path')
                ->get();

            $results = [
                'total' => $pendingDocuments->count(),
                'processed' => 0,
                'failed' => 0,
                'details' => []
            ];

            foreach ($pendingDocuments as $document) {
                $processResult = $this->processDocument($document);
                
                $responseData = $processResult->getData(true);
                $isSuccess = $responseData['success'] ?? false;
                
                $results['details'][] = [
                    'document_id' => $document->id,
                    'title' => $document->title,
                    'success' => $isSuccess,
                    'status' => $document->fresh()->processing_status
                ];

                if ($isSuccess) {
                    $results['processed']++;
                } else {
                    $results['failed']++;
                }
            }

            $summaryResult = $this->updateMedicalRecordSummary($medicalRecordId);
            $summaryData = $summaryResult->getData(true);

            return ApiResponseClass::sendResponse(['processing_results' => $results,'medical_record_summary' => $summaryData['data'] ?? null], trans('messages.batch_processing_completed'), Response::HTTP_OK, true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.batch_processing_failed'));
        }
    }

    public function updateMedicalRecordSummary(int $medicalRecordId)
    {
        try {
            $completedDocuments = Document::where('medical_record_id', $medicalRecordId)
            ->where('processing_status', 'completed')
                ->whereNotNull(['summary', 'extracted_text'])
                ->select(['id', 'title', 'document_type', 'summary', 'extracted_text', 'processed_at'])
                ->orderBy('processed_at', 'desc')
                ->get();

            if ($completedDocuments->isEmpty()) {
                return ApiResponseClass::sendResponse(null, trans('messages.no_completed_documents_found'), Response::HTTP_NOT_FOUND, false);
            }

            if (!$this->nlpService->isServiceAvailable()) {
                return ApiResponseClass::sendResponse(null, trans('messages.nlp_service_unavailable'), Response::HTTP_SERVICE_UNAVAILABLE, false);
            }

            $combinedText = $this->prepareCombinedText($completedDocuments);
            
            if (empty($combinedText)) {
                return ApiResponseClass::sendResponse(null, trans('messages.no_meaningful_text_found'), Response::HTTP_BAD_REQUEST, false);
            }

            $summaryResult = $this->nlpService->generateMedicalRecordSummary(
                $combinedText, 
                $medicalRecordId, 
                300
            );

            if (!$summaryResult['success']) {
                return ApiResponseClass::sendResponse(null, trans('messages.summarization_failed'), Response::HTTP_INTERNAL_SERVER_ERROR, false);
            }

            $medicalRecord = MedicalRecord::findOrFail($medicalRecordId);
            $medicalRecord->update([
                'description_summarization' => $summaryResult['comprehensive_summary'],
                'medical_entities' => !empty($summaryResult['medical_entities']) ? 
                    json_encode($summaryResult['medical_entities']) : null,
                'summary_metadata' => !empty($summaryResult['metadata']) ? 
                    json_encode($summaryResult['metadata']) : null,
                'summary_last_updated' => now(),
                'processed_documents_count' => $completedDocuments->count(),
                'summarization_method' => 'enhanced_comprehensive'
            ]);

            return ApiResponseClass::sendResponse([
                'summary' => $summaryResult['comprehensive_summary'],
                'medical_entities' => $summaryResult['medical_entities'],
                'metadata' => $summaryResult['metadata']
            ], trans('messages.medical_record_summary_updated'), Response::HTTP_OK, true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.medical_record_summary_update_failed'));
        }
    }

    public function getProcessingStatus(int $medicalRecordId)
    {
        try {
            $documents = Document::where('medical_record_id', $medicalRecordId)
                ->whereNotNull('file_path')
                ->get();

            $statusCounts = $documents->groupBy('processing_status')
                ->map(fn($group) => $group->count())
                ->toArray();

            $totalWithFiles = $documents->count();
            $completed = $statusCounts['completed'] ?? 0;

            $medicalRecord = MedicalRecord::find($medicalRecordId);

            $status = [
                'total_documents_with_files' => $totalWithFiles,
                'pending' => $statusCounts['pending'] ?? 0,
                'processing' => $statusCounts['processing'] ?? 0,
                'completed' => $completed,
                'failed' => $statusCounts['failed'] ?? 0,
                'completion_percentage' => $totalWithFiles > 0 ? round(($completed / $totalWithFiles) * 100, 2) : 0,
                'has_pending' => ($statusCounts['pending'] ?? 0) > 0 || ($statusCounts['processing'] ?? 0) > 0,
                'all_completed' => $totalWithFiles > 0 && $completed === $totalWithFiles,
                'medical_record_has_summary' => $medicalRecord && !empty($medicalRecord->description_summarization),
                'medical_record_summary_updated' => $medicalRecord?->summary_last_updated,
                'processed_documents_count' => $medicalRecord?->processed_documents_count ?? 0
            ];

            if ($medicalRecord) {
                $status = array_merge($status, [
                    'summarization_method' => $medicalRecord->summarization_method ?? 'basic',
                    'has_medical_entities' => !empty($medicalRecord->medical_entities),
                    'has_summary_metadata' => !empty($medicalRecord->summary_metadata)
                ]);

                if (!empty($medicalRecord->summary_metadata)) {
                    $metadata = json_decode($medicalRecord->summary_metadata, true);
                    $status = array_merge($status, [
                        'summary_model_used' => $metadata['model_used'] ?? 'unknown',
                        'summary_processing_method' => $metadata['processing_method'] ?? 'unknown',
                        'summary_original_length' => $metadata['original_length'] ?? 0,
                        'summary_final_length' => $metadata['summary_length'] ?? 0
                    ]);
                }
            }

            return ApiResponseClass::sendResponse($status, trans('messages.processing_status_retrieved'), Response::HTTP_OK, true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.processing_status_retrieval_failed'));
        }
    }

    public function retryFailedDocuments(int $medicalRecordId)
    {
        try {
            $failedDocuments = Document::where('medical_record_id', $medicalRecordId)
                ->where('processing_status', 'failed')
                ->whereNotNull('file_path')
                ->get();

            foreach ($failedDocuments as $document) {
                $document->update([
                    'processing_status' => 'pending',
                    'processing_error' => null
                ]);
            }

            return $this->processAllPendingDocuments($medicalRecordId);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.retry_failed_documents_failed'));
        }
    }

    public function refreshMedicalRecordSummary(int $medicalRecordId)
    {
        try {
            $summaryResult = $this->updateMedicalRecordSummary($medicalRecordId);
            $statusResult = $this->getProcessingStatus($medicalRecordId);
            
            $summaryData = $summaryResult->getData(true);
            $statusData = $statusResult->getData(true);
            
            return ApiResponseClass::sendResponse([
                'summary_update' => $summaryData['data'] ?? null,
                'processing_status' => $statusData['data'] ?? null
            ], trans('messages.medical_record_summary_refreshed'), Response::HTTP_OK, true);
            
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.medical_record_summary_refresh_failed'));
        }
    }

    public function getMedicalRecordSummaryDetails(int $medicalRecordId)
    {
        try {
            $medicalRecord = MedicalRecord::find($medicalRecordId);
            
            if (!$medicalRecord) {
                return ApiResponseClass::sendResponse(null, trans('messages.medical_record_not_found'), Response::HTTP_NOT_FOUND, false);
            }

            $details = [
                'has_summary' => !empty($medicalRecord->description_summarization),
                'summary' => $medicalRecord->description_summarization,
                'summary_length' => strlen($medicalRecord->description_summarization ?? ''),
                'last_updated' => $medicalRecord->summary_last_updated,
                'processed_documents_count' => $medicalRecord->processed_documents_count ?? 0,
                'summarization_method' => $medicalRecord->summarization_method ?? 'unknown'
            ];

            if (!empty($medicalRecord->medical_entities)) {
                try {
                    $details['medical_entities'] = json_decode($medicalRecord->medical_entities, true);
                    $details['has_medical_entities'] = true;
                } catch (\Exception $e) {
                    $details['has_medical_entities'] = false;
                }
            } else {
                $details['has_medical_entities'] = false;
                $details['medical_entities'] = null;
            }

            if (!empty($medicalRecord->summary_metadata)) {
                try {
                    $details['metadata'] = json_decode($medicalRecord->summary_metadata, true);
                    $details['has_metadata'] = true;
                } catch (\Exception $e) {
                    $details['has_metadata'] = false;
                }
            } else {
                $details['has_metadata'] = false;
                $details['metadata'] = null;
            }

            return ApiResponseClass::sendResponse($details, trans('messages.medical_record_summary_details_retrieved'), Response::HTTP_OK, true);

        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.medical_record_summary_details_failed'));
        }
    }

    public function testSummarizationApproaches(string $text, int $maxLength = 150)
    {
        if (!$this->nlpService->isServiceAvailable()) {
            return ApiResponseClass::sendResponse(null, trans('messages.nlp_service_unavailable_for_testing'), Response::HTTP_SERVICE_UNAVAILABLE, false);
        }

        try {
            $result = $this->nlpService->testSummarization($text, $maxLength);
            return ApiResponseClass::sendResponse($result, trans('messages.summarization_test_completed'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.summarization_test_failed'));
        }
    }

    private function prepareCombinedText($documents): string
    {
        $sections = [];
        
        foreach ($documents as $document) {
            $processedDate = $document->processed_at?->format('Y-m-d H:i:s') ?? 'Unknown';
            
            $documentHeader = sprintf(
                "=== Document: %s ===\nType: %s\nProcessed: %s",
                $document->title,
                $document->document_type,
                $processedDate
            );
            
            $documentSection = [$documentHeader];
            
            if (!empty($document->summary)) {
                $documentSection[] = "SUMMARY: " . trim($document->summary);
            }
            
            $sections[] = implode("\n", $documentSection);
        }
        
        $combinedText = implode("\n\n" . str_repeat("-", 50) . "\n\n", $sections);
        
        if (strlen($combinedText) > 6000) {
            $chunks = array_chunk($sections, 3);
            $prioritizedText = '';
            
            foreach ($chunks as $chunk) {
                $chunkText = implode("\n\n" . str_repeat("-", 30) . "\n\n", $chunk);
                if (strlen($prioritizedText . $chunkText) <= 5500) {
                    $prioritizedText .= ($prioritizedText ? "\n\n" . str_repeat("-", 50) . "\n\n" : "") . $chunkText;
                } else {
                    break;
                }
            }
            
            $combinedText = $prioritizedText;
        }
        
        return $combinedText;
    }
}