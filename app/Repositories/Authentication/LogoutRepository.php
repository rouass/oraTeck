<?php

namespace App\Repositories\Authentication;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogoutRepository
{
    public function logout(): array
    {
        try {
            if (!auth('api')->check()) {
                return [
                    'success' => false,
                    'statusCode' => Response::HTTP_UNAUTHORIZED, 
                    'message' => trans('messages.unauthenticated'),
                    'data' => [],
                ];
            }

            auth('api')->user()->token()->revoke();

            return [
                'success' => true,
                'statusCode' => Response::HTTP_OK, 
                'message' => trans('messages.logout_success'),
                'data' => [],
            ];
        } catch (\Exception $e) {
            Log::error('Logout failed:', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'statusCode' => Response::HTTP_INTERNAL_SERVER_ERROR, 
                'message' => trans('messages.logout_failed'),
                'data' => [],
            ];
        }
    }
}