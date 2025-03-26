<?php

namespace App\Http\Requests\Admin\Assistant;

use App\Http\Requests\BaseRequest;

class AssistantCreateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'    => 'required|string|max:' . config('constants.assistant_name_length'),
            'last_name'     => 'required|string|max:' . config('constants.assistant_name_length'),
            'email'         => 'required|email|unique:users,email',
            'date_of_birth' => 'required|integer',
            'phone_number'  => 'required|string|max:'. config('constants.assistant_number'),
            'department_id' => 'required|integer|exists:departments,id',
        ];
    }
}