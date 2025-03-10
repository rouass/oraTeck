<?php

namespace App\Http\Controllers\PasswordReset;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordReset\SendResetLinkRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;
use App\Services\PasswordReset\ResetPasswordService;

class SendResetLinkController extends Controller
{
    public function __construct(private  ResetPasswordService $resetPasswordService) {}

    public function __invoke(SendResetLinkRequest $request): Response
    {
        try {
            $this->resetPasswordService->sendLink($request->validated());
            return ApiResponseClass::sendResponse(null,trans('messages.auth.reset_link_sent'),Response::HTTP_OK,true);
        } catch (InvalidCredentialsException $e) { 
            return ApiResponseClass::sendResponse(null,$e->getMessage(),$e->getCode(),false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($ex, trans('messages.error_occurred'));
        }
    }
}