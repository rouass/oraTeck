<?php

namespace App\Http\Requests\Admin\Block;

use App\Http\Requests\BaseRequest ;

class ListBlockRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:'. config('constants.block_name_length'),
            'hospital_id' => 'nullable|exists:hospitals,id',
            'per_page' => 'nullable|integer|min' . config('constants.block_per_page_min') . '|max:' . config('constants.block_per_page_max')

        ];
    }
}