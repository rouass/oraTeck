<?php

namespace App\Http\Controllers\API\PasswordReset;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ShowResetFormController extends Controller
{
    public function __invoke($token = null): JsonResponse
    {
        if ($token) {
            return response()->json([
                'success' => true,
                'statusCode' => Response::HTTP_OK,
                'message' => trans('messages.reset_link_valid'),
                'data' => [
                    'token' => $token,
                    'email' => request('email'),
                ],
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'success' => false,
                'statusCode' => Response::HTTP_BAD_REQUEST,
                'message' => trans('messages.invalid_token'),
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}