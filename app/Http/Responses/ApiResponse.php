<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Return a standardized success response.
     */
    public static function success(mixed $data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Return a standardized paginated response.
     */
    public static function paginated(LengthAwarePaginator $paginator, mixed $items, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data' => $items,
            'pagination' => [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    /**
     * Return a standardized error response.
     *
     * @param  array<string, mixed>  $errors
     */
    public static function error(string $message, int $code = 400, array $errors = []): JsonResponse
    {
        $response = [
            'message' => $message,
        ];

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
