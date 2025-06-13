<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Classes\ApiResponseClass;
use App\Http\Requests\Admin\Assistant\UpdateAssistantRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Services\AssistantService;
use Illuminate\Http\UploadedFile;

class UpdateAssistantController
{
    public function __construct(private readonly AssistantService $assistantService)
    {}

    public function __invoke(UpdateAssistantRequest $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validated();

            $data = $this->prepareUpdateData($validated, $request);

            $assistant = $this->assistantService->updateAssistant($id, $data);
            $formattedAssistant = $this->assistantService->formatAssistantForResponse($assistant);

            return ApiResponseClass::sendResponse($formattedAssistant,trans('messages.admin.assistant_updated'),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null,trans('messages.admin.assistant_not_found'),Response::HTTP_NOT_FOUND,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }
    private function prepareUpdateData(array $validated, UpdateAssistantRequest $request): array
    {
        $data = [
            'user_data' => [],
            'assistant_data' => [],
            'files' => [],
        ];

        $userFields = ['email', 'phone_number', 'contract_type'];
        $assistantFields = ['status', 'department_id'];
        $fileFields = ['cin_document', 'contract_document'];

        foreach ($userFields as $field) {
            if (array_key_exists($field, $validated)) {
                $data['user_data'][$field] = $validated[$field];
            }
        }

        foreach ($assistantFields as $field) {
            if (array_key_exists($field, $validated)) {
                $data['assistant_data'][$field] = $validated[$field];
            }
        }

        foreach ($fileFields as $field) {
            if ($request->hasFile($field) && ($file = $request->file($field)) instanceof UploadedFile) {
                $data['files'][$field] = $file;
            }
        }

        return $data;
    }
}
