<?php

namespace App\Http\Requests\Admin\Hospital;

use App\Http\Requests\BaseRequest;

class UpdateHospitalRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:' . config('constants.hospital_name_length'),
            'address' => 'sometimes|string|max:' . config('constants.hospital_address_length'),
            'city' => 'sometimes|string',
            'state' => 'sometimes|string',
            'postal_code' => 'sometimes|string',
            'country' => 'sometimes|string',
            'email' => 'sometimes|email|unique:hospitals,email,' . $this->route('id'),
            'phone_number' => 'nullable|string',
            'website' => 'nullable|url',
            'bed_capacity' => 'sometimes|integer',
        ];
    }

   
}