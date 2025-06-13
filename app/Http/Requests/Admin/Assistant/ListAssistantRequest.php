<?php

namespace App\Http\Requests\Admin\Assistant;

use App\Http\Requests\BaseRequest;

class ListAssistantRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'department_id' => 'nullable|integer|exists:departments,id',
            'per_page' => 'nullable|integer|min:' . config('constants.per_page_min') . '|max:100',
            'page' => 'nullable|integer|min:' . config('constants.page_min'),
            'sort_field' => 'nullable|string|in:' . implode(',', config('constants.assistant_sort_fields', ['created_at'])),
            'sort_direction' => 'nullable|string|in:' . implode(',', config('constants.sort_directions')),
        ];
    }
}