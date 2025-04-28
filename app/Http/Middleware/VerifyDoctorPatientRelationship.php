<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class VerifyDoctorPatientRelationship extends BaseDoctorAccessMiddleware
{
    protected function checkAccess(Request $request, int $doctorId): bool
    {
        $recordId = $request->route('record_id');
        return $this->medicalRecordRepository->canDoctorAccessMedicalRecord($doctorId, $recordId);
    }
    
    protected function getErrorMessage(): string
    {
        return trans('messages.not_authorized_for_this_patient');
    }
}