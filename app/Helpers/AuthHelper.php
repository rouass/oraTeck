<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

function getAuthenticatedUser($guard = null)
{
    $user = Auth::guard($guard)->user();

    if (!$user) {
        return null; 
    }

    return $user;
}