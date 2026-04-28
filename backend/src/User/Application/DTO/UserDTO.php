<?php

namespace App\User\Application\DTO;

use JsonSerializable;

readonly class UserDTO implements JsonSerializable
{
    public function __construct(
        public int $id,
        public ?string $username,
        public string $email,
        public string $createdAt,
        public string $updatedAt
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}