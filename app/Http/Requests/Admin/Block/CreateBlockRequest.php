<?php

namespace App\Http\Requests\Admin\Block;

use App\Http\Requests\BaseRequest;

class CreateBlockRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
             'name' => 'required|string|max:' . config('constants.block_name_length'),
            'hospital_id' => 'required|exists:hospitals,id',
            'floor_number' => 'nullable|integer',
            'capacity' => 'nullable|integer',
        ];
    }
}
