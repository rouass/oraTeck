<?php

namespace App\Http\Requests\Prescription;

use App\Http\Requests\BaseRequest;

class CreatePrescriptionRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'instructions' => 'required|string',
            'start_date' => 'nullable|integer',
            'end_date' => 'nullable|integer|after_or_equal:start_date',
            'medications' => 'required|array',
            'medications.*.medication_id' => 'required_without:medications.*.is_new_medication|exists:medications,id',
            'medications.*.is_new_medication' => 'nullable|boolean',
            'medications.*.medication_details' => 'required_if:medications.*.is_new_medication,true|array',
            'medications.*.medication_details.name' => 'required_if:medications.*.is_new_medication,true|string',
            'medications.*.medication_details.description' => 'nullable|string',
            'medications.*.medication_details.side_effects' => 'nullable|string',
            'medications.*.medication_details.manufacturer' => 'nullable|string',
            'medications.*.medication_details.category_id' => 'nullable|exists:medication_categories,id',
            'medications.*.dosage' => 'required|string',
            'medications.*.frequency' => 'required|string',
            'medications.*.duration' => 'required|string',
            'ignore_allergies' => 'nullable|boolean',
        ];
    }
}