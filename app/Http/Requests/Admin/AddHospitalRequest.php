<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseRequest;

class AddHospitalRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'required|email|unique:hospitals,email',
        ];
    }
}