<?php

namespace App\Http\Controllers\Admin\UserInvitation;

use App\Http\Requests\Admin\UserInvitation\ResendInvitationRequest;
use App\Services\Admin\UserInvitationService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class ResendInvitationController {
    public function __construct(private readonly UserInvitationService $userInvitationService) {}
    
    public function __invoke(ResendInvitationRequest $request)
    {
        try {
            $this->userInvitationService->resendInvitation($request->input('email'));
            return ApiResponseClass::sendResponse(null, trans('messages.invitation_resent'),Response::HTTP_OK,true);
            
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::throwError(new \Exception(trans('messages.invitation_not_found')),trans('messages.invitation_not_found'),Response::HTTP_NOT_FOUND);
            
        } catch (\LogicException $e) {
            return ApiResponseClass::sendResponse(null,trans('messages.invitation_still_valid'),Response::HTTP_OK,false);
            
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'),Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}