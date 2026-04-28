<?php

namespace App\Shared\Infrastructure\Response;

use Symfony\Component\HttpFoundation\JsonResponse;

final class ApiResponse
{
    private function __construct() {}

    public static function success(string $message, ?array $data = null, int $code = JsonResponse::HTTP_OK): JsonResponse
    {
        return new JsonResponse([
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public static function created(string $message, ?array $data = null): JsonResponse
    {
        return self::success($message, $data, JsonResponse::HTTP_CREATED);
    }

    public static function noContent(string $message = 'No content'): JsonResponse
    {
        return new JsonResponse([
            'message' => $message,
        ], JsonResponse::HTTP_NO_CONTENT);
    }

    public static function error(string $message, int $code = JsonResponse::HTTP_BAD_REQUEST): JsonResponse
    {
        return new JsonResponse([
            'message' => $message,
            'data' => null,
        ], $code);
    }

    public static function badRequest(string $message = 'Bad request'): JsonResponse
    {
        return self::error($message, JsonResponse::HTTP_BAD_REQUEST);
    }

    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::error($message, JsonResponse::HTTP_UNAUTHORIZED);
    }

    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error($message, JsonResponse::HTTP_NOT_FOUND);
    }

    public static function conflict(string $message = 'Conflict'): JsonResponse
    {
        return self::error($message, JsonResponse::HTTP_CONFLICT);
    }

    public static function serverError(string $message = 'Internal server error'): JsonResponse
    {
        return self::error($message, JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
    }

    public static function validationError(array $errors): JsonResponse
    {
        return new JsonResponse([
            'message' => 'Validation failed',
            'data' => ['errors' => $errors],
        ], JsonResponse::HTTP_BAD_REQUEST);
    }
}