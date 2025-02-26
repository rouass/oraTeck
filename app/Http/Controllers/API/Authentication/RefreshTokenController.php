<?php

namespace App\Http\Controllers\API\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\RefreshTokenRequest;
use App\Repositories\Authentication\RefreshTokenRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class RefreshTokenController extends Controller
{
    public function __construct(private RefreshTokenRepository $refreshtokenRepository) {}

    public function __invoke(RefreshTokenRequest $request): JsonResponse
    {
        $data = $this->refreshtokenRepository->refreshToken($request->validated()['refresh_token']);

        return response()->json($data, $data['statusCode']);
    }
}