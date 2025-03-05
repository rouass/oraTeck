<?php

namespace App\Http\Requests\PasswordReset;

use App\Http\Requests\BaseRequest;

class SendResetLinkRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users,email'
        ];
    }
}