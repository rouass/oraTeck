<?php

namespace App\Http\Controllers\API\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\LoginRequest;
use App\Services\Authentication\AuthenticationService;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response; 

class LoginController extends Controller
{
    protected AuthenticationService $authService;

    public function __construct(AuthenticationService $authService)
    {
        $this->authService = $authService;
    }

    public function __invoke(LoginRequest $request)
    {
        try {
            $data = $this->authService->login($request->validated());
            return ApiResponseClass::sendResponse($data, trans('messages.auth.login_success'), Response::HTTP_OK,true);
        } catch (InvalidCredentialsException $ex) {
            return ApiResponseClass::sendResponse(null, $ex->getMessage(), $ex->getCode(),false);
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, trans('messages.error_occurred'));
        }
    }
}