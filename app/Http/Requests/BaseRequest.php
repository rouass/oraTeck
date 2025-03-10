<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;

class BaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            ApiResponseClass::sendResponse(['errors' => $validator->errors()],trans('messages.validation_errors'),Response::HTTP_UNPROCESSABLE_ENTITY,false)
        );
    }
}