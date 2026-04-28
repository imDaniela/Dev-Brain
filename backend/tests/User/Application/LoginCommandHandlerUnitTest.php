<?php

namespace Tests\User\Application;

use App\User\Application\Command\InvalidCredentialsException;
use App\User\Application\Command\LoginCommand;
use App\User\Application\Command\LoginCommandHandler;
use App\User\Domain\Entity\User;
use App\User\Domain\ValueObject\Email;
use App\User\Domain\ValueObject\Password;
use PHPUnit\Framework\TestCase;

final class LoginCommandHandlerUnitTest extends TestCase
{
    private LoginCommandHandler $handler;
    private object $mockRepository;

    protected function setUp(): void
    {
        $this->mockRepository = (object) [
            'user' => null,
        ];
        
        $this->handler = new LoginCommandHandler(
            new class($this->mockRepository) implements \App\User\Domain\Repository\UserRepositoryInterface {
                private $mock;
                public function __construct(object $mock) { $this->mock = $mock; }
                public function findById(string $id): ?User { return null; }
                public function findByEmail(Email $email): ?User { return $this->mock->user; }
                public function save(User $user): void {}
                public function delete(User $user): void {}
            },
            'test-secret-key-min-32-characters-long'
        );
    }

    public function testLoginSuccessful(): void
    {
        $user = User::create(
            Email::fromString('test@example.com'),
            Password::fromPlainPassword('password123')
        );
        $this->mockRepository->user = $user;

        $command = new LoginCommand('test@example.com', 'password123');
        $result = $this->handler->handle($command);

        $this->assertNotNull($result->token);
        $this->assertCount(3, explode('.', $result->token));
    }

    public function testLoginInvalidCredentials(): void
    {
        $user = User::create(
            Email::fromString('test@example.com'),
            Password::fromPlainPassword('password123')
        );
        $this->mockRepository->user = $user;

        $command = new LoginCommand('test@example.com', 'wrongpassword');

        $this->expectException(InvalidCredentialsException::class);
        $this->handler->handle($command);
    }

    public function testLoginUserNotFound(): void
    {
        $this->mockRepository->user = null;

        $command = new LoginCommand('nonexistent@example.com', 'password123');

        $this->expectException(InvalidCredentialsException::class);
        $this->handler->handle($command);
    }

    public function testLoginInvalidEmailFormat(): void
    {
        $command = new LoginCommand('not-an-email', 'password');

        $this->expectException(\InvalidArgumentException::class);
        $this->handler->handle($command);
    }
}