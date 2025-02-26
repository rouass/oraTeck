<?php

namespace App\Http\Controllers\API\PasswordReset;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordReset\SendResetLinkRequest;
use App\Repositories\PasswordReset\SendResetLinkRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SendResetLinkController extends Controller
{
    public function __construct(private SendResetLinkRepository $sendResetLinkRepository) {}

    public function __invoke(SendResetLinkRequest $request): JsonResponse
    {
        $data = $this->sendResetLinkRepository->sendResetLink($request->validated());

        return response()->json($data, $data['statusCode']);
    }
}