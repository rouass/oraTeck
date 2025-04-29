<?php

namespace App\Services\MedicalRecord;

use App\Interfaces\MedicalRecord\MedicalRecordAccessInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;

class MedicalRecordAccessService
{
    private $medicalRecordAccess;
    
    public function __construct(MedicalRecordAccessInterface $medicalRecordAccess) 
    {
        $this->medicalRecordAccess = $medicalRecordAccess;
    }
    
    public function getMedicalRecord(int $patientId, int $userId, string $userType): array
    {
        $medicalRecord = $this->medicalRecordAccess->getMedicalRecord($patientId, $userId, $userType);
        
        if (!$medicalRecord) {
            if ($userType === 'doctor') {
                throw new AuthorizationException(trans('messages.not_authorized_to_view_record'));
            } else {
                throw new ModelNotFoundException(trans('messages.medical_record_not_found'));
            }
        }
        
        return [
            'data' => $medicalRecord,
            'message' => trans('messages.medical_record_retrieved')
        ];
    }
}
