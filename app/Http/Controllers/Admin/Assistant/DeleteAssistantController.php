<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Classes\ApiResponseClass;
use App\Interfaces\AssistantRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Services\AssistantService;

class DeleteAssistantController
{
    public function __construct(
        private readonly AssistantService $assistantService
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        try {
            $this->assistantService->deleteAssistant($id);

            return ApiResponseClass::sendResponse(
                null,
                trans('messages.admin.assistant_deleted'),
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
            return ApiResponseClass::sendResponse(
                null,
                trans('messages.admin.assistant_delete_failed'),
                Response::HTTP_BAD_REQUEST,
                false
            );
        }
    }
}