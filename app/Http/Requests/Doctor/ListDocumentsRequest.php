<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class ListDocumentsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'document_type' => 'nullable|string|in:exam,report',
            'per_page' => 'nullable|integer'
        ];
    }
}