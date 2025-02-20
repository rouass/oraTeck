<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;




class AuthenticationController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($validated)) {
            $user = Auth::user();

            $response = Http::post(config('app.url') . '/oauth/token', [
                'grant_type' => 'password',
                'client_id' => "2",
                'client_secret' => "MjrTZyNJ2gkw7TTe1AjFsOsdbRMd0NrWRrXJi6AZ",
                'username' => $validated['email'],
                'password' => $validated['password'],
            ]);

            if ($response->successful()) {
                $tokenData = $response->json();
                $userData = [
                    'id' => $user->id,
                ];

                return response()->json([
                    'success' => true,
                    'statusCode' => 200,
                    'message' => 'User has been logged in successfully.',
                    'data' => [
                        'user' => $userData,
                        'token' => $tokenData['access_token'],
                        'expires_in' => $tokenData['expires_in'],
                    ],
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'statusCode' => 500,
                    'message' => 'Failed to obtain tokens.',
                    'errors' => $response->json(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => false,
                'statusCode' => 401,
                'message' => 'Unauthorized.',
                'errors' => 'Invalid credentials provided.',
            ], 401);
        }
    }

    public function refreshToken(Request $request)
    {
        $validated = $request->validate([
            'refresh_token' => 'required|string',
        ]);

        $response = Http::asForm()->post(env('APP_URL') . '/oauth/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $validated['refresh_token'],
            'client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
            'client_secret' => env('PASSPORT_PASSWORD_SECRET'),
        ]);

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'Token refreshed successfully.',
                'data' => $response->json(),
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'statusCode' => 500,
                'message' => 'Failed to refresh token.',
                'errors' => $response->json(),
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $user = Auth::guard('api')->user();

        if ($user) {
            $user->tokens->each(function ($token) {
                $token->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully.',
            ], 204);
        }

        return response()->json([
            'success' => false,
            'message' => 'No user authenticated.',
        ], 400);
    }



}