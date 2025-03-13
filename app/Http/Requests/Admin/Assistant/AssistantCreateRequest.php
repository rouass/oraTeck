<?php

namespace App\Http\Requests\Admin\Assistant;

use App\Http\Requests\BaseRequest;

class AssistantCreateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules()
    {
        return [
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'department_id' => 'required|exists:departments,id',
            'per_page' => 'nullable|integer|min:' . config('constants.hospital_per_page_min') . '|max:' . config('constants.hospital_per_page_max'),
            'date_of_birth' => 'required|integer',
            'phone_number'  => 'required|string|max:20',
        ];
    }
}