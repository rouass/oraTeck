<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientMiddleware extends RoleMiddleware 
{
   
    public function handle(Request $request, Closure $next, $role = 5)
    {
        return parent::handle($request, $next, $role);
    }
}