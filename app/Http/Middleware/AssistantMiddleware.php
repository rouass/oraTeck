<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AssistantMiddleware extends RoleMiddleware
{
     public function handle(Request $request, Closure $next, $role= 4 )
    {
        return parent::handle($request, $next, $role);
    }
}
