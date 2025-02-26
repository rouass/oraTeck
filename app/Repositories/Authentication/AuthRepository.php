<?php

namespace App\Repositories\Authentication;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response; 

class AuthRepository
{
    public function login(array $credentials): array
    {
        if (!Auth::attempt($credentials)) {
            return [
                'statusCode' => Response::HTTP_UNAUTHORIZED, 
                'message' => trans('messages.invalid_credentials'),
                'data' => [],
            ];
        }

        $response = Http::post(config('constants.app_url') . '/oauth/token', [
            'grant_type' => 'password',
            'client_id' => config('constants.passport_password_client_id'),
            'client_secret' => config('constants.passport_password_client_secret'),
            'username' => $credentials['email'],
            'password' => $credentials['password'],
        ]);

        if ($response->successful()) {
            $tokenData = $response->json();
            $user = Auth::user();

            return [
                'statusCode' => Response::HTTP_OK, 
                'message' => trans('messages.login_success'),
                'data' => [
                    'user' => $user,
                    'token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'],
                    'expires_in' => $tokenData['expires_in'],
                ],
            ];
        } else {
            return [
                'statusCode' => Response::HTTP_INTERNAL_SERVER_ERROR, 
                'message' => trans('messages.failed_to_obtain_token'),
                'data' => $response->json(),
            ];
        }
    }

    public function refreshToken(string $refreshToken): array
    {
        $response = Http::post(config('constants.app_url') . '/oauth/token', [
            'grant_type' => 'refresh_token',
            'client_id' => config('constants.passport_password_client_id'),
            'client_secret' => config('constants.passport_password_client_secret'),
            'refresh_token' => $refreshToken,
        ]);

        if ($response->successful()) {
            return [
                'statusCode' => Response::HTTP_OK, 
                'message' => trans('messages.token_refreshed'),
                'data' => $response->json(),
            ];
        } else {
            return [
                'statusCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
                'message' => trans('messages.failed_to_refresh_token'),
                'data' => $response->json(),
            ];
        }
    }
}