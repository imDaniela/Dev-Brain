<?php

namespace App\User\Application\Command;

readonly class CreateUserCommand
{
    public function __construct(
        public string $email,
        public string $password
    ) {}
}