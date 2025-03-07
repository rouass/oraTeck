<?php

namespace App\Http\Requests\Admin\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class HospitalCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'email'   => 'required|email|unique:hospitals,email',
        ];
    }
}