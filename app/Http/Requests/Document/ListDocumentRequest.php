<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class ListDocumentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'type' => 'sometimes|string|in:lab,imaging,consultation,prescription',
            'per_page' => 'sometimes|integer',
        ];
    }
}
