<?php

namespace App\Repositories\Authentication;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Interfaces\Authentication\AuthenticationRepositoryInterface;

class AuthenticationRepository implements AuthenticationRepositoryInterface
{
    public function login(array $credentials): ?array
    {
        $user = User::where('email', $credentials['email'])->first();

        $response = Http::post (/*'http://172.28.49.79:8000/oauth/token'*/
        config('constants.app_url') . config('constants.passport_url'), [
            'grant_type' => 'password',
            'client_id' => config('constants.passport_password_client_id'),
            'client_secret' => config('constants.passport_password_secret'),
            'username' => $credentials['email'],
            'password' => $credentials['password'],
        ]);

        if ($response->failed()) {
            return null;
        }

        $tokenData = $response->json();

        return [
            'user_id' => $user->id,
            'role' => $user->role,
            'token' => $tokenData['access_token'],
            'refresh_token' => $tokenData['refresh_token'],
        ];
    }
}