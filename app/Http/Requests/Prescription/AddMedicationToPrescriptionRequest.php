<?php

namespace App\Http\Requests\Prescription;

use App\Http\Requests\BaseRequest;

class AddMedicationToPrescriptionRequest extends BaseRequest
{
    public function authorize()
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'prescription_id' => 'required|exists:prescriptions,id',
            'medication_id' => 'required|exists:medications,id',
            'dosage' => 'required|string',
            'frequency' => 'required|string',
            'duration' => 'required|string',
        ];
    }
}