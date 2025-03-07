<?php

namespace App\Http\Requests\Admin\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class HospitalListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}