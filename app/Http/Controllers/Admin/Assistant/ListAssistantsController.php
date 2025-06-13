<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Classes\ApiResponseClass;
use App\Http\Requests\Admin\Assistant\ListAssistantRequest;
use App\Interfaces\AssistantRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AssistantService;

class ListAssistantsController
{
    public function __construct(
        private readonly AssistantService $assistantService
    ) {}

    public function __invoke(ListAssistantRequest $request): JsonResponse
    {
        try {
            $filters = $this->extractFilters($request);
            $assistants = $this->assistantService->getPaginatedAssistants($filters);

            return ApiResponseClass::sendResponse(
                $assistants,
                trans('messages.admin.assistants_retrieved'),
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }

    private function extractFilters(ListAssistantRequest $request): array
    {
        return [
            'search' => $request->input('search'),
            'per_page' => $request->input('per_page', config('constants.per_page_default')),
            'page' => $request->input('page', config('constants.page_default')),
            'department_id' => $request->input('department_id'),
            'sort_field' => $request->input('sort_field', 'created_at'),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}