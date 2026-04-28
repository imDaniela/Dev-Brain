<?php

namespace App\User\Application\Command;

use App\User\Application\DTO\AuthDTO;
use App\User\Domain\Exception\UserException;
use App\User\Domain\ValueObject\Email;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class LoginCommandHandler
{
    private const JWT_EXPIRY = 3600;

    public function __construct(
        private readonly \App\User\Domain\Repository\UserRepositoryInterface $userRepository,
        private readonly string $jwtSecret = 'your-jwt-secret-key-change-in-production'
    ) {}

    public function __invoke(LoginCommand $command): AuthDTO
    {
        return $this->handle($command);
    }

    public function handle(LoginCommand $command): AuthDTO
    {
        try {
            $email = Email::fromString($command->email);
        } catch (\InvalidArgumentException) {
            throw UserException::badRequest('Invalid email format');
        }

        $user = $this->userRepository->findByEmail($email);

        if ($user === null || !$user->password->verify($command->password)) {
            throw UserException::unauthorized('Invalid credentials');
        }

        $token = $this->generateJwt((string) $user->id, $user->email->value);

        return new AuthDTO($token);
    }

    private function generateJwt(string $userId, string $email): string
    {
        $now = time();
        $payload = [
            'sub' => $userId,
            'email' => $email,
            'iat' => $now,
            'exp' => $now + self::JWT_EXPIRY,
        ];

        return JWT::encode($payload, $this->jwtSecret, 'HS256');
    }
}