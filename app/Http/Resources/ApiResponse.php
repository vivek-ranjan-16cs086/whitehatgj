<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class ApiResponse
{
    public static function success(mixed $data = [], string $message = 'Fetched successfully.', int $code = 200): JsonResponse
    {
        return response()->json(['message' => $message, 'status' => true, 'data' => $data], $code);
    }

    public static function fromStorefront(JsonResponse $response): JsonResponse
    {
        $payload = $response->getOriginalContent();
        $data = $payload['data'] ?? [];
        if (isset($payload['meta'])) {
            $data = [
                'items' => $data,
                'meta' => $payload['meta'],
                'facets' => $payload['facets'],
                'categories' => $payload['categories'],
            ];
        } elseif (isset($payload['related'])) {
            $data = ['product' => $data, 'related' => $payload['related']];
        }

        return self::success($data, $payload['message'] ?? 'Fetched successfully.', $response->getStatusCode());
    }

    public static function handleException(Response $response, Throwable $exception, Request $request): Response
    {
        if (!$request->is('api/*') || $response->getStatusCode() < 400) {
            return $response;
        }

        $code = $response->getStatusCode();
        $message = match ($code) {
            401 => 'Authentication failed.',
            403 => 'Access denied.',
            404 => 'Resource not found.',
            405 => 'Method not allowed.',
            422 => 'Validation failed.',
            429 => 'Too many requests. Please try again later.',
            default => $code >= 500 ? 'Server error.' : 'Request failed.',
        };
        $data = $exception instanceof ValidationException ? ['errors' => $exception->errors()] : [];
        $result = response()->json(['message' => $message, 'status' => false, 'data' => $data], $code);
        foreach (['Retry-After', 'Allow', 'WWW-Authenticate', 'X-RateLimit-Limit', 'X-RateLimit-Remaining'] as $header) {
            if ($response->headers->has($header)) {
                $result->headers->set($header, $response->headers->get($header));
            }
        }

        return $result;
    }
}
