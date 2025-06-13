<?php

namespace App\Http\Requests\Admin\Department;

use Illuminate\Foundation\Http\FormRequest;

class CreateDepartmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'block_id' => 'required|integer|exists:blocks,id',
            'number_of_beds' => 'required|integer',
            'number_of_rooms' => 'required|integer',
        ];
    }

}