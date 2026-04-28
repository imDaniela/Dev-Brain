<?php

namespace App\User\Application\Command;

use App\User\Domain\Exception\UserException;

final class DeleteUserCommandHandler
{
    public function __construct(
        private readonly \App\User\Domain\Repository\UserRepositoryInterface $userRepository
    ) {}

    public function __invoke(DeleteUserCommand $command): void
    {
        $this->handle($command);
    }

    public function handle(DeleteUserCommand $command): void
    {
        $user = $this->userRepository->findById($command->id);

        if ($user === null) {
            throw UserException::notFound('User not found');
        }

        $this->userRepository->delete($user);
    }
}