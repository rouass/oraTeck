<?php

namespace App\Classes;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response; 

class ApiResponseClass
{
    public static function throwError($e, $message)
    {
        $message = $message ?? trans('messages.error_occurred');

        Log::error('Error: ' . $e->getMessage());

        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $message,
        ], Response::HTTP_BAD_REQUEST));
    }

    public static function sendResponse($result, $message, $code, $success)
    {
        $response = [
            'success' => $success,
            'data' => $result,
        ];

        if (!empty($message)) {
            $response['message'] = $message;
        }

        return response()->json($response, $code);
    }
}