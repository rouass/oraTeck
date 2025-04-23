<?php

namespace App\Http\Requests\Medication;

use App\Http\Requests\BaseRequest;

class CreateMedicationRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'name' => 'required|string|unique:medications,name',
            'description' => 'nullable|string',
            'side_effects' => 'nullable|string',
            'manufacturer' => 'nullable|string',
            'category_id' => 'nullable|exists:medication_categories,id',
        ];
    }
}