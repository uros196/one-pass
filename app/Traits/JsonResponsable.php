<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

trait JsonResponsable
{
    /**
     * Return a successful JSON response.
     */
    public function sendResponse(mixed $result = null, ?string $message = null): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message ?? __('Success'),
            'data'    => $result,
        ];

        return response()->json(
            Arr::whereNotNull($response),
            Response::HTTP_OK
        );
    }

    /**
     * Return an error JSON response.
     */
    public function sendError(?string $error = null, mixed $errorMessages = [], int $code = 404): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $error ?? __('Error!'),
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }
}
