<?php

namespace App\Http\Controllers\Patient;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Patient\GenerateAccessKeyRequest;
use App\Services\PatientService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Exception;

class GenerateAccessKeyController extends Controller
{
    public function __construct(private readonly PatientService $service)
    {}

    public function __invoke(GenerateAccessKeyRequest $request): JsonResponse
    {
        try {
            $result = $this->service->generateAccessKey($request->patient_id);
            
            return ApiResponseClass::sendResponse($result,trans('messages.access_key_generated'), Response::HTTP_OK, true);
        } catch (Exception $e) {
            return ApiResponseClass::throwError($e, $e->getMessage());
        }
    }
}