<?php

namespace App\User\Domain\Repository;

use App\User\Domain\Entity\User;
use App\User\Domain\ValueObject\Email;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findAll(int $page = 1, int $limit = 20): array;

    public function findByEmail(Email $email): ?User;

    public function save(User $user): void;

    public function delete(User $user): void;
}