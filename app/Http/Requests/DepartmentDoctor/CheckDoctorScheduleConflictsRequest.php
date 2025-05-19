<?php

namespace App\Http\Requests\DepartmentDoctor;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\BaseRequest;

class CheckDoctorScheduleConflictsRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'department_id' => 'required|exists:departments,id',
            'working_days' => 'required|array',
            'working_days.*.day' => 'required|integer',
            'working_days.*.start_time' => 'required|date_format:H:i',
            'working_days.*.end_time' => 'required|date_format:H:i|after:working_days.*.start_time',
        ];
    }
}