<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\BaseRequest;

class UpdatePatientRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . request()->route('id'),
            'date_of_birth' => 'sometimes|date',
            'phone_number' => 'sometimes|string',
            'gender' => 'sometimes|string',
            'blood_group' => 'sometimes|string',
            'emergency_contact_name' => 'sometimes|string',
            'emergency_contact_phone' => 'sometimes|string',
        ];
    }
}