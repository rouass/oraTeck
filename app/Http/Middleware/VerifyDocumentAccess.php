<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Interfaces\Doctor\PatientMedicalRecordRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;

class VerifyDocumentAccess
{
    public function __construct(private readonly PatientMedicalRecordRepositoryInterface $medicalRecordRepository)
    {}
    
    public function handle(Request $request, Closure $next)
    {
        $documentId = $request->route('documentId');
        
        $user = getAuthenticatedUser('api');
        
        if (!$user || !$user->doctor) {
            throw new AuthorizationException(trans('messages.invalid_doctor_account'));
        }
        
        $doctorId = $user->doctor->id;
        
        if (!$this->medicalRecordRepository->canDoctorAccessDocument($doctorId, $documentId)) {
            throw new AuthorizationException(trans('messages.not_authorized_to_view_document'));
        }
        
        return $next($request);
    }
}