<?php

namespace App\Http\Requests\Document;

use App\Http\Requests\BaseRequest;
class ViewDocumentRequest extends BaseRequest
{
    public function authorize():bool
    {
        return true; 
    }
    public function rules()
    {
        return [
            'id' => 'required|integer|exists:documents,id'
        ];
    }
}