<?php

namespace App\Http\Requests\ConsentRequest;
use App\Http\Requests\BaseRequest;

class TransferRecordsRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'hospital_id' => 'required|exists:hospitals,id',
            'access_key' => 'required|string',
            'department_id' => 'nullable|exists:departments,id',
        ];
    }
}