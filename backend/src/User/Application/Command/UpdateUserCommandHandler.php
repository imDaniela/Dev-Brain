<?php

namespace App\User\Application\Command;

use App\User\Application\DTO\UserDTO;
use App\User\Domain\Exception\UserException;
use App\User\Domain\ValueObject\Email;
use App\User\Domain\ValueObject\Password;

final class UpdateUserCommandHandler
{
    public function __construct(
        private readonly \App\User\Domain\Repository\UserRepositoryInterface $userRepository
    ) {}

    public function __invoke(UpdateUserCommand $command): UserDTO
    {
        return $this->handle($command);
    }

    public function handle(UpdateUserCommand $command): UserDTO
    {
        $user = $this->userRepository->findById($command->id);

        if ($user === null) {
            throw UserException::notFound('User not found');
        }

        if ($command->email !== null) {
            $email = Email::fromString($command->email);
            $existing = $this->userRepository->findByEmail($email);

            if ($existing !== null && $existing->id !== $user->id) {
                throw UserException::conflict('Email already in use');
            }

            $user->updateEmail($email);
        }

        if ($command->password !== null) {
            $password = Password::fromPlain($command->password);
            $user->updatePassword($password);
        }

        $this->userRepository->save($user);

        return new UserDTO(
            $user->id,
            $user->username,
            $user->email->value,
            $user->createdAt->format('Y-m-d H:i:s'),
            $user->updatedAt->format('Y-m-d H:i:s')
        );
    }
}