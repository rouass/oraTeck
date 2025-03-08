<?php

namespace App\Http\Requests\Admin\Hospital;

use App\Http\Requests\BaseRequest;


class HospitalCreateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email'   => 'required|email|unique:hospitals,email',
        ];
    }
}