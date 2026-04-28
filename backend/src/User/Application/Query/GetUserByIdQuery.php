<?php

namespace App\User\Application\Query;

readonly class GetUserByIdQuery
{
    public function __construct(
        public int $id
    ) {}
}