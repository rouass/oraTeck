<?php

namespace App\Services;

use App\Interfaces\NLPServiceInterface;
use App\Models\Document;
use App\Classes\ApiResponseClass;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class NLPService implements NLPServiceInterface
{
    private string $nlpEndpoint;
    private int $timeout;
    private bool $enabled;
    private int $retryAttempts;
    private int $retryDelay;

    public function __construct()
    {
        $this->nlpEndpoint = config('services.nlp.endpoint');
        $this->timeout = config('services.nlp.timeout');
        $this->enabled = config('services.nlp.enabled');
        $this->retryAttempts = config('services.nlp.retry_attempts', 3);
        $this->retryDelay = config('services.nlp.retry_delay', 5);
    }

    public function isServiceAvailable(): bool
    {
        if (!$this->enabled) {
            return false;
        }

        try {
            $response = Http::timeout(10)->get($this->nlpEndpoint . '/health');
            return $response->successful();
        } catch (\Exception $e) {
            Log::warning("NLP service health check failed: " . $e->getMessage());
            return false;
        }
    }

    public function processDocument(Document $document): JsonResponse
    {
        if (!$this->enabled) {
            return ApiResponseClass::sendResponse(
                null, 
                'NLP service is disabled', 
                Response::HTTP_SERVICE_UNAVAILABLE, 
                false
            );
        }

        try {
            $fileContents = Storage::get($document->file_path);
            $fileName = $document->original_name ?: basename($document->file_path);

            $response = $this->makeRequestWithRetry(function() use ($fileContents, $fileName, $document) {
                return Http::timeout($this->timeout)
                    ->attach('file', $fileContents, $fileName)
                    ->post($this->nlpEndpoint . '/process-document', [
                        'medical_record_id' => $document->medical_record_id,
                        'document_type' => $document->document_type,
                        'max_summary_length' => 150
                    ]);
            });

            if ($response->successful()) {
                $result = $response->json();
                
                if ($result['success']) {
                    return ApiResponseClass::sendResponse([
                        'extracted_text' => $result['extracted_text'] ?? '',
                        'summary' => $result['summary'] ?? '',
                        'medical_entities' => $result['medical_entities'] ?? [],
                        'metadata' => $result['metadata'] ?? []
                    ], trans('messages.document_processed_successfully'), Response::HTTP_OK, true);
                } else {
                    throw new \Exception('NLP service returned success=false: ' . ($result['error'] ?? 'Unknown error'));
                }
            }

            throw new \Exception('NLP Processing failed with status ' . $response->status() . ': ' . $response->body());

        } catch (\Exception $e) {
            Log::error("NLP document processing error for document {$document->id}: " . $e->getMessage());
            return ApiResponseClass::throwError($e, trans('messages.document_processing_error'));
        }
    }

    public function extractText(string $filePath): array
    {
        if (!Storage::exists($filePath)) {
            throw new \Exception('File not found in storage: ' . $filePath);
        }

        try {
            $fileContents = Storage::get($filePath);
            
            $response = $this->makeRequestWithRetry(function() use ($fileContents, $filePath) {
                return Http::timeout($this->timeout)
                    ->attach('file', $fileContents, basename($filePath))
                    ->post($this->nlpEndpoint . '/extract-text');
            });

            if ($response->successful()) {
                $result = $response->json();
                if ($result['success']) {
                    return ApiResponseClass::sendResponse([
                        'extracted_text' => $result['extracted_text'],
                        'filename' => $result['filename'],
                        'text_length' => $result['text_length']
                    ], trans('messages.text_extracted_successfully'), Response::HTTP_OK, true);
                }
            }

            return ApiResponseClass::throwError(
                new \Exception('Text extraction failed: ' . $response->body()), 
                trans('messages.text_extraction_failed')
            );

        } catch (\Exception $e) {
            Log::error("NLP text extraction error for file {$filePath}: " . $e->getMessage());
            return ApiResponseClass::throwError($e, trans('messages.text_extraction_error'));
        }
    }

    public function generateSummary(string $text, int $maxLength = 150): array
    {
        if (empty(trim($text))) {
            return ApiResponseClass::sendResponse(
                null, 
                trans('messages.cannot_generate_summary_empty_text'), 
                Response::HTTP_BAD_REQUEST, 
                false
            );
        }

        try {
            $response = $this->makeRequestWithRetry(function() use ($text, $maxLength) {
                return Http::timeout($this->timeout)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
                    ])
                    ->post($this->nlpEndpoint . '/summarize', [
                        'text' => trim($text),
                        'max_length' => $maxLength
                    ]);
            });

            if ($response->successful()) {
                $result = $response->json();
                
                if ($result['success']) {
                    $summary = $result['summary'] ?? '';
                    
                    if (empty(trim($summary))) {
                        return ApiResponseClass::sendResponse(
                            null, 
                            trans('messages.nlp_service_returned_empty_summary'), 
                            Response::HTTP_BAD_REQUEST, 
                            false
                        );
                    }
                    
                    return ApiResponseClass::sendResponse([
                        'summary' => $summary,
                        'original_length' => $result['original_length'] ?? 0,
                        'summary_length' => $result['summary_length'] ?? 0
                    ], trans('messages.summary_generated_successfully'), Response::HTTP_OK, true);
                }
            }

            throw new \Exception('Summarization failed: ' . $response->body());
            
        } catch (\Exception $e) {
            Log::error("NLP summarization error: " . $e->getMessage());
            return ApiResponseClass::throwError($e, trans('messages.summarization_error'));
        }
    }

    public function generateMedicalRecordSummary(int $medicalRecordId, string $combinedText): JsonResponse
    {
        try {
            if (empty(trim($combinedText))) {
                return ApiResponseClass::sendResponse([
                    'success' => false,
                    'comprehensive_summary' => '',
                    'medical_entities' => [],
                    'metadata' => []
                ], 'No text available for summarization', Response::HTTP_OK, false);
            }

            $response = $this->makeRequestWithRetry(function() use ($medicalRecordId, $combinedText) {
                return Http::timeout($this->timeout)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
                    ])
                    ->post($this->nlpEndpoint . '/summarize-medical-record', [
                        'medical_record_id' => $medicalRecordId,
                        'combined_text' => $combinedText,
                        'max_length' => 300
                    ]);
            });

            if ($response->successful()) {
                $result = $response->json();
                
                if ($result['success']) {
                    $data = [
                        'success' => true,
                        'comprehensive_summary' => $result['comprehensive_summary'] ?? '',
                        'medical_entities' => $result['medical_entities'] ?? [],
                        'metadata' => [
                            'original_length' => $result['original_length'] ?? 0,
                            'summary_length' => $result['summary_length'] ?? 0,
                            'model_used' => $result['model_used'] ?? 'BART-large-CNN',
                            'processing_method' => $result['processing_method'] ?? 'multi-document-summarization',
                            'documents_processed' => $result['documents_processed'] ?? 0
                        ]
                    ];

                    return ApiResponseClass::sendResponse(
                        $data, 
                        trans('messages.medical_record_summary_generated_successfully'), 
                        Response::HTTP_OK, 
                        true
                    );
                }
            }

            throw new \Exception('Medical record summarization failed: ' . $response->body());
            
        } catch (\Exception $e) {
            Log::error("NLP medical record summarization error for record {$medicalRecordId}: " . $e->getMessage());
            return ApiResponseClass::throwError($e, trans('messages.medical_record_summarization_error'));
        }
    }

    public function testSummarization(string $text, int $maxLength = 150)
    {
        if (empty(trim($text))) {
            return ApiResponseClass::sendResponse(null, trans('messages.cannot_test_summarization_empty_text'), Response::HTTP_BAD_REQUEST, false);
        }

        try {
            $response = Http::timeout($this->timeout)
                ->asForm()
                ->post($this->nlpEndpoint . '/test-summarization', [
                    'text' => trim($text),
                    'max_length' => $maxLength
                ]);

            if ($response->successful()) {
                return ApiResponseClass::sendResponse($response->json(), trans('messages.summarization_test_completed'), Response::HTTP_OK, true);
            }

            throw new \Exception('Summarization test failed: ' . $response->body());
            
        } catch (\Exception $e) {
            throw new \Exception('Summarization test error: ' . $e->getMessage());
        }
    }


    
private function makeRequestWithRetry(callable $requestCallback)
{
    $attempts = 0;
    $lastException = null;

    while ($attempts < $this->retryAttempts) {
        try {
            $response = $requestCallback();
            
            // If the request was successful, return the response
            if ($response->successful()) {
                return $response;
            }
            
            // If it's a server error (5xx), we should retry
            if ($response->serverError()) {
                $lastException = new \Exception(
                    "Server error (HTTP {$response->status()}): {$response->body()}"
                );
            } else {
                // For client errors (4xx), don't retry
                return $response;
            }
            
        } catch (\Exception $e) {
            $lastException = $e;
            Log::warning("NLP request attempt " . ($attempts + 1) . " failed: " . $e->getMessage());
        }

        $attempts++;
        
        // If we have more attempts left, wait before retrying
        if ($attempts < $this->retryAttempts) {
            sleep($this->retryDelay);
        }
    }

    // If we've exhausted all retry attempts, throw the last exception
    if ($lastException) {
        throw new \Exception(
            "NLP request failed after {$this->retryAttempts} attempts. Last error: " . 
            $lastException->getMessage()
        );
    }

    // This should never be reached, but just in case
    throw new \Exception("NLP request failed after {$this->retryAttempts} attempts with unknown error");
}

    
}