<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    
        if (Auth::attempt($validated)) {
            $user = Auth::user();
    
            $response = Http::post(config('constants.app_url') . '/oauth/token', [
                'grant_type' => 'password',
                'client_id' => config('constants.passport_password_client_id'),
                'client_secret' => config('constants.passport_password_secret'),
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
                        'refresh_token' => $tokenData['refresh_token'], // Added refresh token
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
    
        $response = Http::asForm()->post(config('constants.app_url') . '/oauth/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $validated['refresh_token'],
            'client_id' => config('constants.passport_password_client_id'),
            'client_secret' => config('constants.passport_password_secret'),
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
    
}
