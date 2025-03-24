<?php

namespace App\Http\Controllers\Admin\UserInvitation;

use App\Http\Requests\Admin\UserInvitation\ResendInvitationRequest;
use App\Services\Admin\UserInvitationService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ResendInvitationController
{
    public function __construct(private readonly UserInvitationService $userInvitationService) {}

    public function __invoke(ResendInvitationRequest $request)
    {
        try {
            $this->userInvitationService->resendInvitation($request->input('email'));
            return ApiResponseClass::sendResponse(null, trans('messages.invitation_resent'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::throwError($e, trans('messages.invitation_not_found'));
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}