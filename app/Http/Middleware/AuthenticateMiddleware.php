<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = getAuthenticatedUser('api'); 

        if (!$user) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authenticated'), Response::HTTP_UNAUTHORIZED, false);
        }

        return $next($request);
    }
}