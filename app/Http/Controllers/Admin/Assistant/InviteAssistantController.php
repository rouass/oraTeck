<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Assistant\AssistantCreateRequest;
use App\Interfaces\Admin\AssistantRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
use App\Services\Admin\AssistantService;

class InviteAssistantController extends Controller
{
    public function __construct(private readonly AssistantService $assistantService)
    {
    }

    public function __invoke(AssistantCreateRequest $request)
    {
        try {
            $data = $this->extractRequestData($request);
            $assistant = $this->assistantService->createAssistant($data['first_name'],$data['last_name'],$data['email'],$data['date_of_birth'],$data['phone_number'],$data['department_id']);

            return ApiResponseClass::sendResponse($assistant, trans('messages.admin.assistant_created'), Response::HTTP_CREATED, true);
        }catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    private function extractRequestData(AssistantCreateRequest $request): array
    {
        return [
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'date_of_birth' => $request->input('date_of_birth'),
            'phone_number' => $request->input('phone_number'),
            'department_id' => $request->input('department_id'),
        ];
    }
}