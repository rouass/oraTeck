<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\BaseRequest;

class RegisterToHospitalRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'patient_id' => 'required|integer|exists:patients,id',
            // 'hospital_id' => 'required|integer|exists:hospitals,id',
            'access_key' => 'required|string',
        ];
    }
}
