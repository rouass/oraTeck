<?php

namespace App\Http\Requests\Admin\Department;

use App\Http\Requests\BaseRequest ;


class UpdateDepartmentRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'sometimes|required|string|max:' . config('constants.department_name_length'),
            'block_id' => 'sometimes|required|exists:blocks,id',
        ];
    }
}
