<?php

namespace App\User\Infrastructure\Security;

final class JwtPayload
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
        public readonly int $issuedAt,
        public readonly int $expiresAt
    ) {}
}