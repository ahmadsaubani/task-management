<?php

namespace App\Helpers;
use Illuminate\Pagination\LengthAwarePaginator;


class ResponseHelper
{
    public static function success(string $message, $data = null, int $statusCode = 200)
    {
        if ($data instanceof LengthAwarePaginator) {
            return response()->json([
                'message' => $message,
                'data' => $data->items(),
                'pagination' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                    'has_more' => $data->hasMorePages(),
                ],
            ], $statusCode);
        }
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    public static function error(string $message, array $errors = [], int $statusCode = 500)
    {
        $isValidHttpCode = $statusCode >= 100 && $statusCode <= 599;

        if (!$isValidHttpCode || $statusCode >= 500) {
            if (empty($message)) {
                $message = 'An unexpected error occurred.';
            }
            $statusCode = 500;
        }

        return response()->json([
            'message' => $message,
            'errors'  => $errors,
        ], $statusCode);
    }

    public static function errorException(\Throwable $e)
    {
        return self::error($e->getMessage(), $e->getTrace(), $e->getCode());
    }
}
