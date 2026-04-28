<?php

namespace App\User\Application\Command;

readonly class UpdateUserCommand
{
    public function __construct(
        public int $id,
        public ?string $email = null,
        public ?string $password = null
    ) {}
}