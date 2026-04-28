<?php

namespace App\User\Domain\ValueObject;

use InvalidArgumentException;

final class Password
{
    public function __construct(
        public readonly string $hash
    ) {}

    public static function fromHash(string $hash): self
    {
        if (empty($hash)) {
            throw new InvalidArgumentException('Password hash cannot be empty');
        }

        return new self($hash);
    }

    public static function fromPlain(string $plainPassword, int $cost = 12): self
    {
        $plainPassword = trim($plainPassword);

        if ($plainPassword === '') {
            throw new InvalidArgumentException('Password cannot be empty');
        }

        if (strlen($plainPassword) < 8) {
            throw new InvalidArgumentException('Password must be at least 8 characters');
        }

        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => $cost]);

        if ($hash === false) {
            throw new InvalidArgumentException('Failed to hash password');
        }

        return new self($hash);
    }

    public static function fromPlainPassword(string $plainPassword, int $cost = 12): self
    {
        return self::fromPlain($plainPassword, $cost);
    }

    public function verify(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->hash);
    }

    public function needsRehash(): bool
    {
        return password_needs_rehash($this->hash, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public function __toString(): string
    {
        return $this->hash;
    }
}