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
            'per_page' => 'nullable|integer|min:'.config('constants.per_page_min'),
            'page' => 'nullable|integer|min:'.config('constants.page_min'),
            'search' => 'nullable|string',
            'sort_field' => 'nullable|string|in:' . implode(',', config('constants.hospital_sort_fields')),
            'sort_direction' => 'nullable|string|in:' . implode(',', config('constants.hospital_sort_directions')),
        ];
    }
}  