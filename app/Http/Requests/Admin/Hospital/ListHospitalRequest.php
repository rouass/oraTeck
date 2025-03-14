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

            'per_page' => 'nullable|integer|min:'.config('constants.hospital_per_page_min').'|max:'.config('constants.hospital_per_page_max'),
            'page' => 'nullable|integer|min:'.config('constants.hospital_page_min'),
            'search' => 'nullable|string',
            'name' => 'nullable|string|max:' . config('constants.hospital_name_length'),
            'address' => 'nullable|string|max:' . config('constants.hospital_address_length'),
            'email' => 'nullable|email|max:' . config('constants.hospital_email_length'),
            'sort_field' => 'nullable|string|in:' . implode(',', config('constants.hospital_sort_fields')),
            'sort_direction' => 'nullable|string|in:' . implode(',', config('constants.hospital_sort_directions')),
        ];
    }
}  