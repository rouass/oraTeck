<?php

namespace App\Http\Requests\Admin\Block;

use App\Http\Requests\BaseRequest;

class UpdateBlockRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:' . config('constants.block_name_length'),
            'hospital_id' => 'nullable|exists:hospitals,id',
            'floor_number' => 'nullable|integer|min:0|max:100',
            'capacity' => 'nullable|integer|min:1|max:1000',
        ];
    }
}