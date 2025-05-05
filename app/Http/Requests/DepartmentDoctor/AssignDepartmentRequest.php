<?php 

namespace App\Http\Requests\DepartmentDoctor;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\BaseRequest;
 
class AssignDepartmentRequest extends BaseRequest 
{
    private array $departmentIds;
    private bool $isActive;
    
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'is_active' => 'required|boolean',
            'working_days' => 'required|array',
            'working_days.*.day' => 'required|integer|min:1|max:7',
            'working_days.*.start_time' => 'required|date_format:H:i',
            'working_days.*.end_time' => 'required|date_format:H:i|after:working_days.*.start_time',
        ];
    }
    
    public function messages(): array
    {
        return [
            'working_days.required' => 'Working days are required',
            'working_days.array' => 'Working days must be an array',
            'working_days.*.day.required' => 'Day number is required',
            'working_days.*.day.integer' => 'Day must be an integer (1-7)',
            'working_days.*.day.min' => 'Day must be between 1 and 7',
            'working_days.*.day.max' => 'Day must be between 1 and 7',
            'working_days.*.start_time.required' => 'Start time is required',
            'working_days.*.start_time.date_format' => 'Start time must be in HH:MM format',
            'working_days.*.end_time.required' => 'End time is required',
            'working_days.*.end_time.date_format' => 'End time must be in HH:MM format',
            'working_days.*.end_time.after' => 'End time must be after start time',
        ];
    }
}