<?php

namespace App\Helpers;

class XhrResponse
{
    public static function success($data = array(), $message = 'success')
    {
        return response()->json(['success' => true, 'data' => $data, 'message' => $message]);
    }

    public static function error($data = array(), $message = 'error', $statusCode = 422)
    {
        return response()->json(['success' => false, 'data' => $data, 'message' => $message]);
    }
}
