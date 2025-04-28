<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class VerifyDocumentAccess extends BaseDoctorAccessMiddleware
{
    protected function checkAccess(Request $request, int $doctorId): bool
    {
        $documentId = $request->route('documentId');
        return $this->medicalRecordRepository->canDoctorAccessDocument($doctorId, $documentId);
    }
    
    protected function getErrorMessage(): string
    {
        return trans('messages.not_authorized_to_view_document');
    }
}