<?php
use Illuminate\Support\Facades\Auth;

function getAuthenticatedUser($guard)
{
    $user = Auth::guard($guard)->user();
    if (!$user) {
        return null; 
    }

    return $user;
}