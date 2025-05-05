<?php

namespace App\Http\Controllers\Patient;

use App\Http\Requests\Patient\ValidateAccessKeyRequest;
use App\Services\PatientService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Exception;

class ValidateAccessKeyController extends Controller {
    public function __construct(private readonly PatientService $service)
    {}
    
    public function __invoke(ValidateAccessKeyRequest $request): JsonResponse
    {
        try {
            $result = $this->service->validateAccessKey(
                $request->access_key,
                $request->patient_id
            );
            
            $message = $result['valid'] ? trans('messages.access_key_valid') : trans('messages.access_key_invalid');
            $status = $result['valid'] ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST;
            
            return ApiResponseClass::sendResponse($result, $message, $status, $result['valid']);
        } catch (Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.access_key_validation_failed'));
        }
    }
}