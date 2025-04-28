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

    public function rules()
    {
        $minAge = config('constants.age_min');
        $maxAge = config('constants.age_max');
        
        $minAge = Carbon::now()->subYears($maxAge)->timestamp;
        $maxAge   = Carbon::now()->subYears($minAge)->timestamp;
        return [
            'first_name'        => 'required|string',
            'last_name'         => 'required|string',
            'email'             => 'required|email|unique:users,email',
            'department_id'     => 'required|exists:departments,id',
            'date_of_birth'     => "required|integer|min:{$minAge}|max:{$maxAge}",
            'phone_number'      => 'required|string',
            'cin_document'      => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png',
            'contract_document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png',
            'contract_type'     => 'required|integer|min:1|max:3',
        ];
    }
}