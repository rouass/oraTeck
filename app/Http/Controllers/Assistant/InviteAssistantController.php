<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Assistant\AssistantCreateRequest;
use App\Services\AssistantService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class InviteAssistantController extends Controller
{
    public function __construct(private readonly AssistantService $assistantService) {}

    public function __invoke(AssistantCreateRequest $request): JsonResponse
    {
        try {
            $assistant = $this->assistantService->createAssistant($request->input('first_name'),$request->input('last_name'),$request->input('email'),$request->input('date_of_birth'),$request->input('phone_number'),$request->input('department_id'),$request->file('cin_document'),$request->file('contract_document'),$request->input('contract_type'));

            return ApiResponseClass::sendResponse($assistant,trans('messages.admin.assistant_created'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'));
        }
    }
}
