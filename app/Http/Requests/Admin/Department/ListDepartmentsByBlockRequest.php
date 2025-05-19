<?php

namespace App\Http\Requests\Admin\Department;

use App\Http\Requests\BaseRequest;

class ListDepartmentsByBlockRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'blockId' => 'required|integer|exists:blocks,id',
            'search' => 'nullable|string',
            'per_page' => 'nullable|integer',
            'page' => 'nullable|integer',
            'sort_field' => 'nullable|string',
            'sort_direction' => 'nullable|string',
        ];
    }
    
   
}