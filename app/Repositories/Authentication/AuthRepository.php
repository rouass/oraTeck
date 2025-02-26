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

        $response = Http::post(config('constants.appurl') . config('constants.passporturl'), [
            'grant_type' => 'password',
            // 'client_id' => config('constants.passportpasswordclientid'),
            // 'client_secret' => config('constants.passportpasswordclientsecret'),
            'client_id' => '2',
            'client_secret' => 'MjrTZyNJ2gkw7TTe1AjFsOsdbRMd0NrWRrXJi6AZ',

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
                    'user_id' => $user->id, 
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

   
}