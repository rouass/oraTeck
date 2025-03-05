<?php

namespace App\Http\Controllers\API\PasswordReset;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class ShowResetFormController extends Controller
{
    public function __invoke($token = null): Response
    {
        if (!$token) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.invalid_token'), Response::HTTP_BAD_REQUEST, false);
        }

        $data = [
            'token' => $token,
            'email' => request('email'),
        ];

        return ApiResponseClass::sendResponse($data, trans('messages.auth.reset_link_valid'), Response::HTTP_OK, true);
    }
}
