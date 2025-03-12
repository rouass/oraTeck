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
            'per_page' => 'nullable|integer|min:' . config('constants.hospital_per_page_min') . '|max:' . config('constants.hospital_per_page_max'),
        ];
    }
}