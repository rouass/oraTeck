<?php

namespace App\Http\Controllers\Patient;

use App\Classes\ApiResponseClass;
use App\Http\Resources\MedicalRecordResource;
use App\Services\MedicalRecord\MedicalRecordAccessService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetOwnMedicalRecordController
{
    public function __construct(private readonly MedicalRecordAccessService $medicalRecordAccessService)
    {}

    public function __invoke(): JsonResponse
    {
        try {
            $user = getAuthenticatedUser('api');
            $patientId = $user->patient->id;

            $result = $this->medicalRecordAccessService->getMedicalRecord($patientId,$patientId,'patient');

            return ApiResponseClass::sendResponse(new MedicalRecordResource($result['data']),$result['message'],Response::HTTP_OK,true);
            
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListDocumentRequest $request): array
    {
        return [
            'type'     => $request->input('type'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
        ];
    }
}