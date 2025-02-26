<?php

namespace App\Http\Controllers\API\PasswordReset;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordReset\ResetPasswordRequest;
use App\Repositories\PasswordReset\ResetPasswordRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResetPasswordController extends Controller
{
    public function __construct(private ResetPasswordRepository $resetPasswordRepository) {}

    public function __invoke(ResetPasswordRequest $request): JsonResponse
    {
        $data = $this->resetPasswordRepository->resetPassword($request->validated());

        return response()->json($data, $data['statusCode']);
    }
}