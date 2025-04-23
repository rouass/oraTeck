<?php

namespace App\Http\Requests\Medication;

use App\Http\Requests\BaseRequest;

class MedicationDosageRequest extends BaseRequest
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
}