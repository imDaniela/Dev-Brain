<?php

namespace App\User\Application\Query;

readonly class GetAllUsersQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 20
    ) {}
}