<?php

namespace App\Http\Requests\Admin\Department;

use Illuminate\Foundation\Http\FormRequest;

class ListDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'nullable|string|max:' . config('constants.department_name_length'),
            'block_id' => 'nullable|exists:blocks,id',
            'per_page' => 'nullable|integer|min:' . config('constants.department_per_page_min') . '|max:' . config('department.block_per_page_max'),
        ];
    }
}
