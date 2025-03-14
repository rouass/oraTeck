<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Services\Admin\AssistantService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\Assistant\ValidateInvitationRequest;

class ValidateInvitationController
{
    public function __construct(private readonly AssistantService $assistantService)
    {}

    public function __invoke(ValidateInvitationRequest $request)
    {
        $result = $this->assistantService->validateInvitationToken(
            $request->input('email'),
            $request->input('token')
        );

        $statusCode = $result['status'] === 'valid' 
        ? Response::HTTP_OK 
        : ($result['status'] === 'expired' 
            ? Response::HTTP_GONE 
            : Response::HTTP_BAD_REQUEST);

        return ApiResponseClass::sendResponse(['status' => $result['status'],'email' => $result['email'] ?? null],$result['message'],$statusCode,$result['status'] === 'valid');
    }
}