<?php

namespace App\Http\Requests\Allergy;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\BaseRequest;

class CheckAllergyRequest extends BaseRequest
{

    public function rules(): array
    {
        return [
            'patient_id' => 'required|integer|exists:patients,id',
            'medication_ids' => 'required|array',
            'medication_ids.*' => 'integer|exists:medications,id'
        ];
    }

}