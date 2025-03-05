<?php

namespace App\Repositories\Authentication;

use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Authentication\RefreshTokenRepositoryInterface;

class RefreshTokenRepository implements RefreshTokenRepositoryInterface 
{
    public function refreshToken(string $refreshToken): array
    {
            $response = Http::post(config('constants.app_url') . config('constants.passport_url'), [
                'grant_type' => 'refresh_token',
                'refresh_token' => $refreshToken,
                'client_id' => config('constants.passport_password_client_id'),
                'client_secret' => config('constants.passport_password_secret'),
            ]);

            if ($response->failed()) {
                return [
                    'data' => null,
                    'message' => trans('messages.auth.invalid_refresh_token'), 
                    'statusCode' => Response::HTTP_UNAUTHORIZED, 
                ];
            }
            return [
                'data' => $response->json(),
                'message' => trans('messages.auth.token_refreshed'),
                'statusCode' => Response::HTTP_OK,
            ];
    }
}
