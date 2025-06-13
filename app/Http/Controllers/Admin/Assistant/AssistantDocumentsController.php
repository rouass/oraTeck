<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Classes\ApiResponseClass;
use App\Interfaces\AssistantRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Services\AssistantService;

class AssistantDocumentsController
{
    public function __construct(
        private readonly AssistantService $assistantService
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        try {
            $documentsData = $this->assistantService->getAssistantDocuments($id);

            return ApiResponseClass::sendResponse(
                $documentsData,
                trans('messages.admin.assistant_documents_retrieved'),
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
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }
}