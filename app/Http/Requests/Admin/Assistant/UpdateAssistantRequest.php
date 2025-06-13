<?php

namespace App\Http\Requests\Admin\Assistant;

use App\Http\Requests\BaseRequest;
use Carbon\Carbon;

class UpdateAssistantRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'department_id' => 'sometimes|integer|exists:departments,id',
            'contract_type' => 'sometimes|integer|in:1,2,3',
            'status' => 'sometimes|string|in:active,inactive,pending',
            'cin_document' => 'sometimes|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'contract_document' => 'sometimes|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ];
    }


}