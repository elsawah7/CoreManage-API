<?php

namespace App\Http\Traits;

trait ApiHandler

{
    public function successMessage($msg)
    {
        return response()->json([
            'status' => true,
            'message' => $msg
        ], 200);
    }
    public function errorMessage($msg)
    {
        return response()->json([
            'status' => false,
            'message' => $msg
        ], 500);
    }
    public function dataMessage($msg, $data)
    {
        return response()->json([
            'status' => true,
            'message' => $msg,
            'data' => $data
        ], 200);
    }
}
