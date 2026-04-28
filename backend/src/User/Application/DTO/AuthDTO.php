<?php

namespace App\User\Application\DTO;

readonly class AuthDTO
{
    public function __construct(
        public string $token
    ) {}
}