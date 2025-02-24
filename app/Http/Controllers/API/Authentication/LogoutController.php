<?php

namespace App\Http\Controllers\API\Authentication;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        $user = Auth::guard('api')->user();

        if ($user) {
            $request->user()->token()->revoke(); 

            return response()->json([
                'message' => 'Logged out successfully.',
            ], 204);
        }

        return response()->json([
            'message' => 'No user authenticated.',
        ], 400);
    }

}
