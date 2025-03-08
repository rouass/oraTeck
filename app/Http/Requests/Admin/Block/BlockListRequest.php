<?php

namespace App\Http\Requests\Admin\Block;

use Illuminate\Foundation\Http\FormRequest;

class BlockListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'hospital_id' => 'nullable|exists:hospitals,id',
            'per_page' => 'nullable|integer|min:1|max:100'
        ];
    }
}