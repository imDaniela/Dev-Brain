<?php

namespace App\User\Domain\ValueObject;

use InvalidArgumentException;

final class Email
{
    private function __construct(
        public readonly string $value
    ) {}

    public static function fromString(string $email): self
    {
        $email = trim($email);

        if ($email === '') {
            throw new InvalidArgumentException('Email cannot be empty');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email format');
        }

        return new self($email);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}