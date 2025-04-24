<?php

namespace App\Http\Requests\Document;

use App\Http\Requests\BaseRequest;

class UploadDocumentRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true; 
    }

    public function rules()
    {
        return [
            'title' => 'required|string',
            'document_type' => 'required|string|in:report,exam',
            'created_by' => 'required|exists:doctors,id',
            'department_id' => 'nullable|exists:departments,id',
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png',
            
            'content' => 'required_if:document_type,report|nullable|string',
            'diagnostic' => 'required_if:document_type,report|nullable|string',
            'report.period' => 'nullable|string',
            'report.consultation_date' => 'nullable|date',
            'report.patient_id' => 'nullable|exists:patients,id',
            
            'exam.type' => 'required_if:document_type,exam|nullable|string',
            'exam.result' => 'required_if:document_type,exam|nullable|string',
            'exam.notes' => 'nullable|string',
            'exam.performed_at' => 'nullable|date',
            'exam.patient_id' => 'nullable|exists:patients,id',
        ];
    }
}