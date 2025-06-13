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
             'name' => 'required|string|max:255',
            'block_id' => 'required|integer|exists:blocks,id',
            'number_of_beds' => 'required|integer',
            'number_of_rooms' => 'required|integer',
        ];
    }
}
