<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles)
    {
        $user = getAuthenticatedUser('api'); 

        if (!$user) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authenticated'), Response::HTTP_UNAUTHORIZED, false);
        }

        $rolesArray = explode(',', $roles);
        
        if (!in_array($user->role, $rolesArray)) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authorized'), Response::HTTP_FORBIDDEN, false);
        }   

        return $next($request);
    }
}
