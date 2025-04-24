<?php

namespace App\Http\Requests\DoctorPatient;

use App\Http\Requests\BaseRequest;

class AssignDoctorToPatientRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'is_active' => 'boolean'
        ];
    }
}