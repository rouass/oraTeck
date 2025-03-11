<?php

use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

function getAuthenticatedUser($guard = 'api')
    {
        $user = Auth::guard($guard)->user();

        if (!$user) {
            return ApiResponseClass::sendResponse(null,trans('messages.auth.not_authenticated'),Response::HTTP_UNAUTHORIZED,false);
        }
        
        return $user;
    }