<?php

namespace App\Http\Requests\Admin\Block;

use App\Http\Requests\BaseRequest;

class ListBlockByHospitalRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules()
    {
        return [
            'hospitalId' => 'required|integer|exists:hospitals,id',
            'search' => 'nullable|string|max:255',
            'per_page' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
            'sort_field' => 'nullable|string',
            'sort_direction' => 'nullable|string',
        ];
    }
    
   
}