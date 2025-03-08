<?php

namespace App\Http\Requests\Admin\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class HospitalUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:500',
            'email'   => 'sometimes|email|unique:hospitals,email,' . $this->route('id'),
        ];
    }
}