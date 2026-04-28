<?php

namespace App\User\Domain\Exception;

final class UserException extends \RuntimeException
{
    private int $httpCode;

    private function __construct(string $message, int $httpCode)
    {
        parent::__construct($message);
        $this->httpCode = $httpCode;
    }

    public function getHttpCode(): int
    {
        return $this->httpCode;
    }

    public static function notFound(string $message = 'User not found'): self
    {
        return new self($message, 404);
    }

    public static function conflict(string $message = 'Conflict'): self
    {
        return new self($message, 409);
    }

    public static function unauthorized(string $message = 'Unauthorized'): self
    {
        return new self($message, 401);
    }

    public static function badRequest(string $message = 'Bad request'): self
    {
        return new self($message, 400);
    }
}