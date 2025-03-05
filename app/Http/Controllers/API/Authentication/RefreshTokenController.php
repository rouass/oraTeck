<?php

namespace App\Http\Controllers\API\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\RefreshTokenRequest;
use App\Services\Authentication\RefreshTokenService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class RefreshTokenController extends Controller
{
    protected RefreshTokenService $refreshTokenService;

    public function __construct(RefreshTokenService $refreshTokenService)
    {
        $this->refreshTokenService = $refreshTokenService;
    }

    public function __invoke(RefreshTokenRequest $request)
    {
        try {
            $data = $this->refreshTokenService->refreshToken($request->validated()['refresh_token']);
            return ApiResponseClass::sendResponse($data['data'], $data['message'], $data['statusCode'], true);
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, trans('messages.error_occurred'));
        }
    }
}