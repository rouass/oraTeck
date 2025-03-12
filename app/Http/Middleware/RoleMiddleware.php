<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = getAuthenticatedUser('api'); 

        if (!$user) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authenticated'), Response::HTTP_UNAUTHORIZED, false);
        }

        if ($user->role !== $role) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authorized'), Response::HTTP_FORBIDDEN, false);
        }

        return $next($request);
    }
}