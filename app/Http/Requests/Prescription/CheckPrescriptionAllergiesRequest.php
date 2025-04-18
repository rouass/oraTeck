<?php

namespace App\Http\Requests\Prescription;

use App\Http\Requests\BaseRequest;

class CheckPrescriptionAllergiesRequest extends BaseRequest
{
    public function authorize()
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'medication_ids' => 'required|array',
            'medication_ids.*' => 'required|exists:medications,id',
        ];
    }
}