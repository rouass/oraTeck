<?php

namespace App\Http\Requests\Document;

use App\Http\Requests\BaseRequest;

class UploadDocumentRequest extends BaseRequest 
{
    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'title' => 'required|string|max:255',
            'document_type' => 'required|string|in:report,exam',
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max file size

            'content' => 'required_if:document_type,report|nullable|string',
            'diagnostic' => 'required_if:document_type,report|nullable|string',
            'report.period' => 'nullable|string|max:255',
            'report.patient_id' => 'nullable|exists:patients,id',

            'exam.type' => 'nullable,exam|nullable|string|max:255',
            'exam.result' => 'nullable|nullable|string',
            'exam.notes' => 'nullable|string',
            'exam.performed_at' => 'nullable|date',
            'exam.patient_id' => 'nullable|exists:patients,id',
        ];
    }

}