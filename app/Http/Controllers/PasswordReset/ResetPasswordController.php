<?php

namespace App\Http\Controllers\PasswordReset;

use App\Http\Controllers\Controller;
use App\Services\PasswordReset\ResetPasswordService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\InvalidCredentialsException;
use App\Http\Requests\PasswordReset\ResetPasswordRequest;

class ResetPasswordController extends Controller
{

    public function __construct(private ResetPasswordService $resetPasswordService)
    {}

    public function __invoke(ResetPasswordRequest $request): Response
    {
        try {
            $this->resetPasswordService->resetPassword($request->validated());
            
            return ApiResponseClass::sendResponse(null,trans('messages.auth.password_reset_success'), Response::HTTP_OK, true);
        } catch (InvalidCredentialsException $ex) {
            return ApiResponseClass::sendResponse(null, trans('messages.invalid_credentials'), Response::HTTP_UNAUTHORIZED, false);  
        } catch (\Exception $ex) {
            return ApiResponseClass::throwError($ex,trans('messages.error_occurred'));
        }
    }
}