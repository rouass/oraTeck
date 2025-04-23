<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ListPatientsRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => 'sometimes|string',
            'per_page' => 'sometimes|integer',
            'page' => 'sometimes|integer',
            'sort_field' => 'nullable|string|in:' . implode(',', config('constants.patient_sort_fields')),
            'sort_direction' => 'nullable|string|in:' . implode(',', config('constants.sort_directions')),
        ];
    }
}