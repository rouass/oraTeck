<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\BaseRequest;

class GenerateAccessKeyRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true; 
    }

    public function rules()
    {
        return [
            'patient_id' => 'required|integer|exists:patients,id'
        ];
    }
}