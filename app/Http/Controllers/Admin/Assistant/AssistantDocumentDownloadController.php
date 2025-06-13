<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Classes\ApiResponseClass;
use App\Interfaces\AssistantRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Services\AssistantService;

class AssistantDocumentDownloadController
{
    public function __construct(
        private readonly AssistantService $assistantService
    ) {}

    public function __invoke(int $assistantId, string $documentType): JsonResponse
    {
        try {
            $documentData = $this->assistantService->generateDocumentDownload($assistantId, $documentType);

            return ApiResponseClass::sendResponse(
                $documentData,
                trans('messages.admin.document_url_generated'),
                Response::HTTP_OK,
                true
            );
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(
                null,
                trans('messages.admin.assistant_not_found'),
                Response::HTTP_NOT_FOUND,
                false
            );
        } catch (\InvalidArgumentException $e) {
            return ApiResponseClass::sendResponse(
                null,
                $e->getMessage(),
                Response::HTTP_BAD_REQUEST,
                false
            );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }
}