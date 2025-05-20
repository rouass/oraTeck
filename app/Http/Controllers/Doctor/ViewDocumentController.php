<?php

namespace App\Http\Controllers\Doctor;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Interfaces\Document\DocumentServiceInterface;
use App\Services\AccessLogService;
use App\Models\Document;
use App\Models\MedicalRecord;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ViewDocumentController extends Controller 
{
    public function __construct(
        private readonly DocumentServiceInterface $documentService,
        private readonly AccessLogService $accessLogService
    ) {}

    public function __invoke(Request $request, int $documentId): JsonResponse
    {
        try {
            $doctor = getAuthenticatedUser('api')->doctor;
            $doctorId = $doctor->id;
            
            $result = $this->documentService->getDocument($documentId, $doctorId, 'doctor');
            
            $this->logDoctorDocumentAccess($documentId, $doctorId, $doctor);
            
            return ApiResponseClass::sendResponse(new DocumentResource($result['data']),$result['message'],Response::HTTP_OK,true);
        } catch (AuthorizationException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_FORBIDDEN, false);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
    private function logDoctorDocumentAccess(int $documentId, int $doctorId, $doctor): void
    {
        try {
            $document = Document::with('medicalRecord')->findOrFail($documentId);
            
            $patientId = $document->medicalRecord->patient_id;
            
            $this->accessLogService->log('view', Document::class, $documentId, [
                'doctor_id' => $doctorId,
                'department_id' => $doctor->department_id,
                'hospital_id' => $doctor->hospital_id ?? null,
                'patient_id' => $patientId,
            ]);
            
        } catch (\Exception $e) {
            Log::error($e);
        }
    }
}