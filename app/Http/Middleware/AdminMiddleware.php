<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authenticated'), Response::HTTP_FORBIDDEN, false);
        }

        if ($user->role !== 'admin') {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.not_admin'), Response::HTTP_FORBIDDEN, false);
        }

        return $next($request);
    }
}