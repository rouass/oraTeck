<?php

namespace App\Http\Requests\PasswordReset;

use App\Http\Requests\BaseRequest;

class ShowResetFormRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'token' => ['required', 'string']
        ];
    }
}
