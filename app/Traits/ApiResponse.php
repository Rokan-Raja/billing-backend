<?php

namespace App\Traits;

trait ApiResponse
{
    /**
     * Return a success JSON response.
     *
     * @param  mixed  $data
     * @param  string|null  $message
     * @param  int  $code
     * @return \Illuminate\Http\JsonResponse
     */
    protected function success($data = [], $message = null, $code = 200)
    {
        return response()->json([
            'error' => false,
            'data' => $data,
            'message' => $message
        ], $code);
    }

    /**
     * Return an error JSON response.
     *
     * @param  string|null  $message
     * @param  int  $code
     * @param  mixed  $data
     * @return \Illuminate\Http\JsonResponse
     */
    protected function error($message = null, $code = 400, $data = [])
    {
        return response()->json([
            'error' => true,
            'data' => $data,
            'message' => $message
        ], $code);
    }
}
