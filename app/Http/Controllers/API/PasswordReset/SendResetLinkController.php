w<?php

namespace App\Http\Controllers\API\PasswordReset;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordReset\SendResetLinkRequest;
use App\Services\PasswordReset\SendResetLinkService;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;


class SendResetLinkController extends Controller
{
    public function __construct(
        private SendResetLinkService $sendResetLinkService
    ) {}

    public function __invoke(SendResetLinkRequest $request): Response
    {
        try {
            $this->sendResetLinkService->sendLink($request->validated());
            return ApiResponseClass::sendResponse(null,trans('messages.auth.reset_link_sent'),Response::HTTP_OK, true);
        } catch (PasswordResetException $e) {
            return ApiResponseClass::rollback($e);
        }
    }
}