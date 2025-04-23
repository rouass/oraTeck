<?php

namespace App\Http\Requests\Patient;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\BaseRequest;
class ValidateAccessKeyRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'access_key' => 'required|string'
        ];
    }
}