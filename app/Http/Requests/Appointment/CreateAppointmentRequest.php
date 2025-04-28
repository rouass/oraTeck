<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;
class CreateAppointmentRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'date_hour' => 'required|after:now',
            'notes' => 'nullable|string',
            'reason' => 'required|string',
        ];
    }
}