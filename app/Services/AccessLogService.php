<?php

namespace App\Services;

use App\Models\AccessLog;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AccessLogService 
{
    public function log(string $action, string $resourceType, ?int $resourceId = null, array $additionalData = []): AccessLog
    {
        $logData = [
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'ip_address' => Request::ip(),
        ];
        
        $user = getAuthenticatedUser('api');
        if ($user) {
            $logData['user_id'] = $user->id;
            
            $doctor = Doctor::where('user_id', $user->id)->first();
            if ($doctor) {
                $logData['doctor_id'] = $doctor->id;
                $logData['department_id'] = $doctor->department_id;
                $logData['hospital_id'] = $doctor->hospital_id;
            } 
            elseif ($user->assistant) {
                $logData['assistant_id'] = $user->assistant->id;
                $logData['department_id'] = $user->assistant->department_id;
                $logData['hospital_id'] = $user->assistant->hospital_id ?? null;
            } elseif ($user->patient) {
                $logData['patient_id'] = $user->patient->id;
            }
        }
        
        $logData = array_merge($logData, $additionalData);
        
        return AccessLog::create($logData);
    }
   
    public function logDoctorDocumentAccess(int $documentId, int $medicalRecordId, int $patientId): AccessLog
    {
        $user = Auth::user();
        
        if (!$user) {
            throw new \Exception(trans('messages.no_user_authenticated'));
        }
        
        $doctor = Doctor::where('user_id', $user->id)->first();
        
        if (!$doctor) {
            throw new \Exception(trans('messages.user_authenticated_is_not_doctor'));
        }
        
        return $this->log('view', 'Document', $documentId, [
            'patient_id' => $patientId,
            'doctor_id' => $doctor->id,
            'department_id' => $doctor->department_id,
            'hospital_id' => $doctor->hospital_id,
            'medical_record_id' => $medicalRecordId,
        ]);
    }
}