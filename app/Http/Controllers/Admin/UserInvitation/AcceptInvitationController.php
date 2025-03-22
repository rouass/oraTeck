<?php

namespace App\Http\Controllers\Admin\UserInvitation;

use App\Http\Requests\Admin\UserInvitation\AcceptInvitationRequest;
use App\Services\Admin\UserInvitationService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\Invitation\InvalidInvitationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AcceptInvitationController
{
    public function __construct(private readonly UserInvitationService $userInvitationService) {}

    public function __invoke(AcceptInvitationRequest $request)
    {
        try {
            $this->userInvitationService->acceptInvitation(
                $request->input('email'),
                $request->input('token'),
                $request->input('password')
            );

            return ApiResponseClass::sendResponse(null,trans('messages.admin.account_activated'),Response::HTTP_OK,true);

        }catch (ModelNotFoundException $e) {
            return ApiResponseClass::throwError($e, trans('messages.not_found'));
    
        }catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}