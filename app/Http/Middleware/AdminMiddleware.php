<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class AdminMiddleware extends RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role = 'admin')
    {
        return parent::handle($request, $next, $role);
    }
}