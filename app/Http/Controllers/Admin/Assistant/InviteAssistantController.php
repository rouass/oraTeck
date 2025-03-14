<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Assistant\AssistantCreateRequest;
use App\Services\Admin\AssistantService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class InviteAssistantController extends Controller
{
    protected $assistantService;

    public function __construct(AssistantService $assistantService)
    {
        $this->assistantService = $assistantService;
    }

    public function __invoke(AssistantCreateRequest $request)
    {
        try {
            $assistant = $this->assistantService->create($request->validated());
            return ApiResponseClass::sendResponse(
                $assistant,
                trans('messages.admin.assistant_created'),
                Response::HTTP_CREATED,
                true
            );
        } catch (ValidationException $e) {
            return ApiResponseClass::sendResponse(
                [$e->errors()],
                trans('messages.validation_errors'),
                Response::HTTP_UNPROCESSABLE_ENTITY,
                false
            );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}