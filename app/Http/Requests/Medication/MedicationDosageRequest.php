<?php

namespace App\Http\Requests\Medication;

use Illuminate\Foundation\Http\FormRequest;

class MedicationDosageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:medications,id'
        ];
    }
    
    public function validationData()
    {
        return array_merge($this->route()->parameters(), $this->all());
    }
}