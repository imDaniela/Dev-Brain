<?php

namespace App\User\Application\Command;

readonly class DeleteUserCommand
{
    public function __construct(
        public int $id
    ) {}
}