<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AssistantMiddleware extends RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role = 4)
    {
        $user = getAuthenticatedUser('api');
        
        if (!$user) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authenticated'), Response::HTTP_UNAUTHORIZED, false);
        }
            
        if ($user->role !== User::ROLE_ASSISTANT) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_authorized'), Response::HTTP_FORBIDDEN, false);
        }
        
        $assistant = $user->assistant;
        if (!$assistant) {
            return ApiResponseClass::sendResponse(null, trans('messages.auth.not_configured'), Response::HTTP_FORBIDDEN, false);
        }
        
        $request->attributes->add(['assistant' => $assistant]);
        $request->attributes->add(['department_id' => $assistant->department_id]);
        
        return $next($request);
    }
}