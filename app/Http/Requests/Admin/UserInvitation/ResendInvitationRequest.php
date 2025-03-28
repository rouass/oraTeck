<?php

namespace App\Http\Requests\Admin\UserInvitation;

use App\Http\Requests\BaseRequest;

class ResendInvitationRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:user_invitations,email',
        ];
    }
}