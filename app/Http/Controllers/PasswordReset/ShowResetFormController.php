<?php

namespace App\Http\Controllers\PasswordReset;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\PasswordReset\ResetPasswordRepositoryInterface;
use App\Http\Requests\PasswordReset\ShowResetFormRequest;

class ShowResetFormController extends Controller
{
    public function __construct(private ResetPasswordRepositoryInterface $resetPasswordRepository)
    {
    }

    public function __invoke(ShowResetFormRequest $request): Response
    {
        $credentials = $request->validated();

        if (!$this->resetPasswordRepository->verifyResetToken($credentials)) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.invalid_token'), Response::HTTP_BAD_REQUEST, false);
        }

        return ApiResponseClass::sendResponse($credentials, trans('messages.auth.reset_link_valid'), Response::HTTP_OK, true);
    }
}
