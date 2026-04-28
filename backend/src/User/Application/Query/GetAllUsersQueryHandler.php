<?php

namespace App\User\Application\Query;

use App\User\Application\Collection\UserCollection;
use App\User\Application\DTO\UserDTO;

final class GetAllUsersQueryHandler
{
    public function __construct(
        private readonly \App\User\Domain\Repository\UserRepositoryInterface $userRepository
    ) {}

    public function __invoke(GetAllUsersQuery $query): UserCollection
    {
        return $this->handle($query);
    }

    public function handle(GetAllUsersQuery $query): UserCollection
    {
        $users = $this->userRepository->findAll($query->page, $query->limit);

        $items = array_map(fn($user) => new UserDTO(
            $user->id,
            $user->username,
            $user->email->value,
            $user->createdAt->format('Y-m-d H:i:s'),
            $user->updatedAt->format('Y-m-d H:i:s')
        ), $users);

        return new UserCollection($items);
    }
}