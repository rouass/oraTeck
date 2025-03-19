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
            'name'    => 'string|max:' . config('constants.hospital_name_length'),
            'address' => 'string|max:' . config('constants.hospital_address_length'),
            'email'   => 'email|unique:hospitals,email,' . $this->route('id'),
        ];
    }
}