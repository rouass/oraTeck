<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class ListPatientsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'per_page' => 'nullable|integer|min:'.config('constants.per_page_min'),
            'page' => 'nullable|integer|min:'.config('constants.page_min'),
            'search' => 'nullable|string',
            'sort_direction' => 'nullable|string|in:' . implode(',', config('constants.sort_directions')),
        ];
    }
}