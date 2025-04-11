<?php

namespace App\Http\Requests\Doctor;

use App\Http\Requests\BaseRequest;

class DoctorCreateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules()
    {
        return [
            'first_name'    => 'required|string',
            'last_name'     => 'required|string',
            'email'         => 'required|email|unique:users,email',
            'date_of_birth' => 'required|integer',
            'phone_number'  => 'required|string',
            'speciality'    => 'required|string',
        ];
    }
}