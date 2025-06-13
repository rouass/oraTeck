<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Classes\ApiResponseClass;
use App\Interfaces\AssistantRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AssistantService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowAssistantController
{
    public function __construct(
        private readonly AssistantService $assistantService
    ) {}

    public function __invoke(int $id): JsonResponse
    {
        try {
            $assistant = $this->assistantService->findAssistantById($id);
            
            if (!$assistant) {
                throw new ModelNotFoundException('Assistant not found');
            }

            $formattedAssistant = $this->assistantService->formatAssistantForResponse($assistant);

            return ApiResponseClass::sendResponse(
                $formattedAssistant,
                trans('messages.admin.assistant_retrieved'),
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