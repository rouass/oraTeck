<?php

namespace App\Http\Requests\Admin\Hospital;

use App\Http\Requests\BaseRequest;

class CreateHospitalRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true; 
    }
    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:' . config('constants.hospital_name_length'),
            'address' => 'required|string|max:' . config('constants.hospital_address_length'),
            'email'   => 'required|email|unique:hospitals,email',
        ];
    }
}