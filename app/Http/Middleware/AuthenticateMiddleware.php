<?php
namespace App\Http\Middleware;

// use Illuminate\Auth\Middleware as Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthenticateMiddleware extends Middleware
{
    /**
     * Handle an unauthenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array  $guards
     * @return void
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function redirectTo($request)
    {
        // Always return a JSON response for API requests
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }
}