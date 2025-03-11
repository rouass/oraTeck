<?php

namespace App\Http\Requests\Admin\Hospital;

use App\Http\Requests\BaseRequest;

class ListHospitalRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true; 
    }
    public function rules(): array
    {
        return [
            'name'     => 'nullable|string|max:' . config('constants.hospital_name_length'),
            'address'  => 'nullable|string|max:' . config('constants.hospital_address_length'),
            'email'    => 'nullable|email|max:' . config('constants.hospital_email_length'),
            'per_page' => 'nullable|integer|min:' .config('constants.hospital_per_page_min').'|max:' . config('constants.hospital_per_page_max'),
        ];
    }
}