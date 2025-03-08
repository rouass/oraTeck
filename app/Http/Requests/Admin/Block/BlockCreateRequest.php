<?php

namespace App\Http\Requests\Admin\Block;

use App\Http\Requests\BaseRequest;

class BlockCreateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'hospital_id' => 'required|exists:hospitals,id',
        ];
    }
}