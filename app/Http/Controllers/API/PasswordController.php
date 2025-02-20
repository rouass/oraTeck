<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PasswordController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status == Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'Password reset link sent successfully.',
            ], 200);
        } else {
            return response()->json([
                'message' => __($status),
            ], 500);
        }
    }

    public function showResetForm($token = null)
    {
        if ($token) {
            return response()->json([
                'success' => true,
                'message' => 'Please use this token in your reset password form.',
                'token' => $token,
                'email' => request('email')
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token.',
            ], 400);
        }
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8', 
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->password = Hash::make($request->password);
                $user->save();
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return response()->json([
                'success' => true,
                'message' => 'Password reset successful.',
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => __($status),
            ], 500);
        }
    }
}
