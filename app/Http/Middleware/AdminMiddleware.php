<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'statusCode' => Response::HTTP_FORBIDDEN,
            'message' => trans('messages.unauthorized'),
        ], Response::HTTP_FORBIDDEN);
    }
}
