<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse; 


class AuthenticateMiddleware
{
    public function handle(Request $request, Closure $next): JsonResponse
    {
        try {
            if (!auth('api')->check()) {
                return ApiResponseClass::sendResponse(null,trans('messages.auth.unauthenticated'),Response::HTTP_UNAUTHORIZED,false);
            }

            return $next($request);
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse(null,trans('messages.error_occurred'),Response::HTTP_BAD_REQUEST,false);
        }
    }
}