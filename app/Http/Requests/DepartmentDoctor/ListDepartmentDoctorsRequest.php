<?php

namespace App\Http\Requests\DepartmentDoctor;

use App\Http\Requests\BaseRequest;

class ListDepartmentDoctorsRequest extends BaseRequest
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
            'sort_field' => 'nullable|string|in:speciality,created_at',
            'sort_direction' => 'nullable|string|in:asc,desc',
            'is_active' => 'nullable|boolean'
        ];
    }
}