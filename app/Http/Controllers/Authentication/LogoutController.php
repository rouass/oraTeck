<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Services\Authentication\AuthenticationService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class LogoutController extends Controller
{
    public function __construct(private AuthenticationService $AuthenticationService) {}

    public function __invoke(): Response
    {
        try {
            $result = $this->AuthenticationService->logout();
            return ApiResponseClass::sendResponse(
                null,
                trans('messages.auth.logout_success'),
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex);
        }
    }
}