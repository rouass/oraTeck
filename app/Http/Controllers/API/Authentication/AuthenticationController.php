<?php

namespace App\Http\Controllers\API\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\LoginRequest;
use App\Repositories\Authentication\AuthRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response; 

class AuthenticationController extends Controller
{
    public function __construct(private AuthRepository $authRepository) {}

    public function __invoke(LoginRequest $request): JsonResponse
    {
        $data = $this->authRepository->login($request->validated());

        return response()->json($data, $data['statusCode']);
    }
   
}