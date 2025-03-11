<?php
namespace App\Http\Requests\Admin\Hospital;
use App\Http\Requests\BaseRequest;
class HospitalUpdateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name'    => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:500',
            'email'   => 'sometimes|email|unique:hospitals,email,' . $this->route('id'),
        ];
    }
}