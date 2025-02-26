<?php

namespace App\Http\Controllers\API\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\LogoutRequest;
use App\Repositories\Authentication\LogoutRepository;
use Illuminate\Http\JsonResponse;

class LogoutController extends Controller
{
    public function __construct(private LogoutRepository $logoutRepository) {}

    public function __invoke(LogoutRequest $request): JsonResponse
    {
        $data = $this->logoutRepository->logout();

        return response()->json($data, $data['statusCode']);
    }
}