<?php

namespace App\Http\Requests\Appointment;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'doctor_id' => 'sometimes|exists:doctors,id',
            'date_hour' => 'sometimes|after:now',
            'notes' => 'nullable|string',
            'reason' => 'sometimes|string',
        ];
    }
}