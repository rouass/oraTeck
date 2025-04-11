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
            'is_active' => 'required|boolean'
        ];
    }
}