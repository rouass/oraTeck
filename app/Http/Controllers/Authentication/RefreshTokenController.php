<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\RefreshTokenRequest;
use App\Services\Authentication\AuthenticationService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class RefreshTokenController extends Controller
{
    protected AuthenticationService $AuthenticationService;

    public function __construct(AuthenticationService $AuthenticationService)
    {
        $this->AuthenticationService = $AuthenticationService;
    }

    public function __invoke(RefreshTokenRequest $request)
    {
        try {
            $data = $this->AuthenticationService->refreshToken($request->validated()['refresh_token']);
            return ApiResponseClass::sendResponse($data, 'Token refreshed successfully', Response::HTTP_OK, true);
        } catch (\Exception $ex) {
            return ApiResponseClass::throwError($ex, trans('messages.error_occurred'));
        }
    }
    
}