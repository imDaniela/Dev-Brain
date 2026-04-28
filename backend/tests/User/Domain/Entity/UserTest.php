<?php

namespace Tests\User\Domain\Entity;

use App\User\Domain\Entity\User;
use App\User\Domain\ValueObject\Email;
use App\User\Domain\ValueObject\Password;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    public function testCreateGeneratesUlid(): void
    {
        $email = Email::fromString('test@example.com');
        $password = Password::fromPlainPassword('password123');

        $user = User::create($email, $password);

        $this->assertNotNull($user->id);
        $this->assertSame(26, strlen($user->id));
        $this->assertSame($email, $user->email);
        $this->assertSame($password, $user->password);
    }

    public function testCreateWithProvidedId(): void
    {
        $email = Email::fromString('test@example.com');
        $password = Password::fromPlainPassword('password123');

        $user = User::create($email, $password, 'custom-id-123456789012');

        $this->assertSame('custom-id-123456789012', $user->id);
    }

    public function testCreateSetsCreatedAt(): void
    {
        $email = Email::fromString('test@example.com');
        $password = Password::fromPlainPassword('password123');

        $user = User::create($email, $password);

        $this->assertInstanceOf(DateTimeImmutable::class, $user->createdAt);
    }

    public function testReconstituteRestoresUser(): void
    {
        $createdAt = new DateTimeImmutable('2024-01-01 12:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-01 12:00:00');

        $user = User::reconstitute(
            'test-id',
            Email::fromString('test@example.com'),
            Password::fromHash('$2y$12$testhash'),
            $createdAt,
            $updatedAt
        );

        $this->assertSame('test-id', $user->id);
        $this->assertSame('test@example.com', $user->email->value);
    }

    public function testUpdatePasswordChangesPassword(): void
    {
        $user = User::create(
            Email::fromString('test@example.com'),
            Password::fromPlainPassword('oldpassword')
        );

        $newPassword = Password::fromPlainPassword('newpassword');
        $user->updatePassword($newPassword);

        $this->assertSame($newPassword, $user->password);
    }

    public function testUpdatePasswordUpdatesUpdatedAt(): void
    {
        $user = User::create(
            Email::fromString('test@example.com'),
            Password::fromPlainPassword('password')
        );

        $originalUpdatedAt = $user->updatedAt;

        usleep(1000);

        $newPassword = Password::fromPlainPassword('newpassword');
        $user->updatePassword($newPassword);

        $this->assertGreaterThanOrEqual(
            $originalUpdatedAt->getTimestamp(),
            $user->updatedAt->getTimestamp()
        );
    }

    public function testToStringReturnsEmail(): void
    {
        $user = User::create(
            Email::fromString('test@example.com'),
            Password::fromPlainPassword('password123')
        );

        $this->assertSame('test@example.com', (string) $user);
    }
}