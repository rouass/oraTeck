<?php

namespace App\Http\Requests\Admin\Department;

use App\Http\Requests\BaseRequest;

class CreateDepartmentRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:' . config('constants.department_name_length'),
            'block_id' => 'required|exists:blocks,id',
        ];
    }
}
