<?php

namespace App\Http\Requests\Admin\Assistant;

use App\Http\Requests\BaseRequest;
use Carbon\Carbon;

class CreateAssistantRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $minAge = config('constants.age_min');
        $maxAge = config('constants.age_max');
        
        $minBirthDate = Carbon::now()->subYears($maxAge)->timestamp;
        $maxBirthDate = Carbon::now()->subYears($minAge)->timestamp;

        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'department_id' => 'required|exists:departments,id',
            'date_of_birth' => "required|integer|min:{$minBirthDate}|max:{$maxBirthDate}",
            'phone_number' => 'required|string|max:20',
            'cin_document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'contract_document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'contract_type' => 'required|integer|in:1,2,3',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'The first name field is required.',
            'last_name.required' => 'The last name field is required.',
            'email.required' => 'The email field is required.',
            'email.unique' => 'The email has already been taken.',
            'department_id.exists' => 'The selected department does not exist.',
            'date_of_birth.min' => 'The assistant must be at least ' . config('constants.age_min') . ' years old.',
            'date_of_birth.max' => 'The assistant cannot be older than ' . config('constants.age_max') . ' years.',
            'phone_number.required' => 'The phone number field is required.',
            'cin_document.required' => 'The CIN document is required.',
            'contract_document.required' => 'The contract document is required.',
            'contract_type.required' => 'The contract type is required.',
            'contract_type.in' => 'The contract type must be 1, 2, or 3.',
        ];
    }
}