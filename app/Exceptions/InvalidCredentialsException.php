<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response; 

class InvalidCredentialsException extends Exception
{
    public function __construct($message , $code)
    {
        $message = $message ?? trans('messages.invalid_credentials');
        $code= Response::HTTP_UNAUTHORIZED;
        parent::__construct($message, $code);
    }

    public function render($request)
    {
        return ApiResponseClass::sendResponse(null, $this->getMessage(), $this->getCode(), false);
    }
}