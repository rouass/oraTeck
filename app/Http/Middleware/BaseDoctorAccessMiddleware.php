<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Interfaces\Doctor\PatientMedicalRecordRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;

abstract class BaseDoctorAccessMiddleware
{
    public function __construct(
        protected readonly PatientMedicalRecordRepositoryInterface $medicalRecordRepository
    ) {}
    
    public function handle(Request $request, Closure $next)
    {
        $user = getAuthenticatedUser('api');
        
        if (!$user || !$user->doctor) {
            throw new AuthorizationException(trans('messages.invalid_doctor_account'));
        }
        
        $doctorId = $user->doctor->id;
        
        if (!$this->checkAccess($request, $doctorId)) {
            throw new AuthorizationException($this->getErrorMessage());
        }
        
        return $next($request);
    }
    
    abstract protected function checkAccess(Request $request, int $doctorId): bool;
    
    abstract protected function getErrorMessage(): string;
}