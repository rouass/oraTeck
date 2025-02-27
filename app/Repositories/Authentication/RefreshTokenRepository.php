<?php

namespace App\Repositories\Authentication;

use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class RefreshTokenRepository
{
    public function refreshToken(string $refreshToken): array
    {
        try {
            $response = Http::post(config('constants.appurl') . config('constants.passporturl'), [
                'grant_type' => 'refresh_token',
                'client_id' => '2', 
                'client_secret' => 'MjrTZyNJ2gkw7TTe1AjFsOsdbRMd0NrWRrXJi6AZ',
                'refresh_token' => $refreshToken,
                // 'client_id' => config('constants.passportpasswordclientid'),
                // 'client_secret' => config('constants.passportpasswordclientsecret'),
            ]);

            if ($response->successful()) {
                return [
                    'statusCode' => Response::HTTP_OK,
                    'message' => trans('messages.token_refreshed'),
                    'data' => $response->json(),
                ];
            }

            return [
                'statusCode' => Response::HTTP_BAD_REQUEST,
                'message' => trans('messages.invalid_refresh_token'),
                'data' => $response->json(),
            ];

        } catch (\Exception $e) {
            return [
                'statusCode' => Response::HTTP_BAD_REQUEST, 
                'message' => trans('messages.invalid_refresh_token'),
                'data' => [],
            ];
        }
    }
}
