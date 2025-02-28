<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'statusCode' => Response::HTTP_FORBIDDEN,
                'message' => trans('messages.not_authenticated'),
            ], Response::HTTP_FORBIDDEN);
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'statusCode' => Response::HTTP_FORBIDDEN,
                'message' => trans('messages.not_admin'),
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}