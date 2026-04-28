<?php

namespace App\User\Infrastructure\Security;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

final class AuthorizationService
{
    public function __construct(
        private readonly string $secret = 'your-jwt-secret-key-change-in-production'
    ) {}

    public function validate(?string $token): ?JwtPayload
    {
        if ($token === null) {
            return null;
        }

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

    public function requireAuth(?string $token): JwtPayload
    {
        $payload = $this->validate($token);

        if ($payload === null) {
            throw new UnauthorizedHttpException('Authentication required');
        }

        if ($payload->expiresAt < time()) {
            throw new UnauthorizedHttpException('Token expired');
        }

        return $payload;
    }
}