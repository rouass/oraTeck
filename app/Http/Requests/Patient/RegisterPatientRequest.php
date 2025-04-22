<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\BaseRequest;
use Symfony\Component\HttpFoundation\Response;

class RegisterPatientRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',
            'date_of_birth' => 'required|date',
            'phone_number' => 'required',
            'gender' => 'nullable|string',
            'blood_group' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string',
            'hospital_id' => 'required|exists:hospitals,id',
            'department_id' => 'nullable|exists:departments,id'
        ];
    }
}