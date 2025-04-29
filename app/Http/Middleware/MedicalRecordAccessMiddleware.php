<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Interfaces\MedicalRecord\MedicalRecordAccessInterface;
use Illuminate\Auth\Access\AuthorizationException;

class MedicalRecordAccessMiddleware
{
    
    public function __construct(private readonly MedicalRecordAccessInterface $medicalRecordAccess)
    {}
    
    public function handle(Request $request, Closure $next, string $accessType)
    {
        $user = getAuthenticatedUser('api');
        
        $userId = null;
        $userType = null;
        
        if ($user && $user->doctor) {
            $userId = $user->doctor->id;
            $userType = 'doctor';
        } elseif ($user && $user->patient) {
            $userId = $user->patient->id;
            $userType = 'patient';
        } else {
            throw new AuthorizationException(trans('messages.unauthorized'));
        }
        
        $hasAccess = false;
        
        if ($accessType === 'document') {
            $documentId = $request->route('documentId');
            $hasAccess = $this->medicalRecordAccess->canAccessDocument($userId, $documentId, $userType);
            
            if (!$hasAccess) {
                throw new AuthorizationException(trans('messages.not_authorized_to_view_document'));
            }
        } elseif ($accessType === 'record') {
            $recordId = $request->route('record_id');
            $hasAccess = $this->medicalRecordAccess->canAccessMedicalRecord($userId, $recordId, $userType);
            
            if (!$hasAccess) {
                throw new AuthorizationException(trans('messages.not_authorized_to_view_record'));
            }
        } elseif ($accessType === 'patient') {
            $patientId = $request->route('patientId');
            $hasAccess = $this->medicalRecordAccess->canAccessPatient($patientId, $userId, $userType);
            
            if (!$hasAccess) {
                throw new AuthorizationException(trans('messages.not_authorized_for_this_patient'));
            }
        }
        
        $request->attributes->add([
            'user_id' => $userId,
            'user_type' => $userType
        ]);
        
        return $next($request);
    }
}