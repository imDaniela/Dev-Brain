<?php

namespace App\User\Application\Query;

use App\User\Application\DTO\UserDTO;
use App\User\Domain\Exception\UserException;

final class GetUserByIdQueryHandler
{
    public function __construct(
        private readonly \App\User\Domain\Repository\UserRepositoryInterface $userRepository
    ) {}

    public function __invoke(GetUserByIdQuery $query): UserDTO
    {
        return $this->handle($query);
    }

    public function handle(GetUserByIdQuery $query): UserDTO
    {
        $user = $this->userRepository->findById($query->id);

        if ($user === null) {
            throw UserException::notFound('User not found');
        }

        return new UserDTO(
            $user->id,
            $user->username,
            $user->email->value,
            $user->createdAt->format('Y-m-d H:i:s'),
            $user->updatedAt->format('Y-m-d H:i:s')
        );
    }
}