<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Http\Requests\Admin\Assistant\AcceptInvitationRequest;
use App\Services\Admin\AssistantService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\Invitation\InvalidInvitationException;

class AcceptInvitationController
{
    public function __construct(private readonly AssistantService $assistantService) {}

    public function __invoke(AcceptInvitationRequest $request)
    {
        try {
            $this->assistantService->acceptInvitation(
                $request->input('email'),
                $request->input('token'),
                $request->input('password')
            );

            return ApiResponseClass::sendResponse(null,trans('messages.admin.account_activated'),Response::HTTP_OK,true);

        }catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}