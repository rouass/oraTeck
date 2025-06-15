<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Patient;

class DepartmentRestrictionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = getAuthenticatedUser('api');

        if (!$user || !$user->assistant) {
            return ApiResponseClass::sendResponse(null,trans('messages.auth.not_authenticated'),Response::HTTP_UNAUTHORIZED,false);
        }

        $assistant = $user->assistant;
        $departmentId = $assistant->department_id;

        $patientId = $request->route('id') ?? $request->route('patientId');
        
        if (!$patientId) {
            return $next($request);
        }

        $patient = Patient::find($patientId);

        if (!$patient) {
            return ApiResponseClass::sendResponse(null,trans('messages.patient.not_found'),Response::HTTP_NOT_FOUND,false);
        }

        $isInDepartment = $patient->departments()
            ->where('department_id', $departmentId)
            ->exists();

        return $next($request);
    }
}
