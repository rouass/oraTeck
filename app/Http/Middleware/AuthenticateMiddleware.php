<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('api')->user()->role !== 'admin') {
            return ApiResponseClass::sendResponse(null,trans('messages.admin.not_admin'),Response::HTTP_FORBIDDEN,false);
        }

        return $next($request);
    }
}