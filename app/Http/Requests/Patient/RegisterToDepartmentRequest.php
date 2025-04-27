<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\BaseRequest;

class RegisterToDepartmentRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'patient_id' => 'required|integer|exists:patients,id',
            'access_key' => 'required|string',
        ];
    }
}
