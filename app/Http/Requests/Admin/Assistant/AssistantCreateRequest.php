<?php

namespace App\Http\Requests\Admin\Assistant;

use App\Http\Requests\BaseRequest;
use Carbon\Carbon;

class AssistantCreateRequest extends BaseRequest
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
}