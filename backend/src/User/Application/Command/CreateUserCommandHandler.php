<?php

namespace App\User\Application\Command;

use App\User\Application\DTO\UserDTO;
use App\User\Domain\Entity\User;
use App\User\Domain\Exception\UserException;
use App\User\Domain\ValueObject\Email;
use App\User\Domain\ValueObject\Password;
use App\User\Domain\Repository\UserRepositoryInterface;
final class CreateUserCommandHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function __invoke(CreateUserCommand $command): UserDTO
    {
        return $this->handle($command);
    }

    public function handle(CreateUserCommand $command): UserDTO
    {
        $email = Email::fromString($command->email);
        $existing = $this->userRepository->findByEmail($email);

        if ($existing !== null) {
            throw UserException::conflict('User with this email already exists');
        }

        $password = Password::fromPlain($command->password);
        $user = User::create($email, $password);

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