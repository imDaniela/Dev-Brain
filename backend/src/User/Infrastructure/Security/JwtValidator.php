<?php

namespace App\User\Infrastructure\Security;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class JwtValidator
{
    public function __construct(
        private readonly string $secret = 'your-jwt-secret-key-change-in-production'
    ) {}

    public function validate(string $token): ?JwtPayload
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));

            return new JwtPayload(
                (string) $decoded->sub,
                (string) $decoded->email,
                (int) $decoded->iat,
                (int) $decoded->exp
            );
        } catch (\Exception) {
            return null;
        }
    }
}