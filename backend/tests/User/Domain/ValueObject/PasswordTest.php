<?php

namespace Tests\User\Domain\ValueObject;

use App\User\Domain\ValueObject\Password;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class PasswordTest extends TestCase
{
    public function testFromPlainPasswordCreatesHash(): void
    {
        $password = Password::fromPlainPassword('password123');

        $this->assertNotSame('password123', $password->hash);
        $this->assertStringStartsWith('$2y$', $password->hash);
    }

    public function testFromPlainPasswordThrowsOnEmptyPassword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Password cannot be empty');

        Password::fromPlainPassword('');
    }

    public function testFromPlainPasswordThrowsOnWhitespaceOnly(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Password cannot be empty');

        Password::fromPlainPassword('   ');
    }

    public function testFromPlainPasswordThrowsOnShortPassword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Password must be at least 8 characters');

        Password::fromPlainPassword('short');
    }

    public function testVerifyReturnsTrueForCorrectPassword(): void
    {
        $password = Password::fromPlainPassword('password123');

        $this->assertTrue($password->verify('password123'));
    }

    public function testVerifyReturnsFalseForIncorrectPassword(): void
    {
        $password = Password::fromPlainPassword('password123');

        $this->assertFalse($password->verify('wrongpassword'));
    }

    public function testFromHashCreatesWithoutValidation(): void
    {
        $hash = password_hash('testpassword', PASSWORD_BCRYPT);
        $password = Password::fromHash($hash);

        $this->assertSame($hash, $password->hash);
        $this->assertTrue($password->verify('testpassword'));
    }

    public function testFromHashThrowsOnEmptyHash(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Password hash cannot be empty');

        Password::fromHash('');
    }

    public function testNeedsRehashReturnsFalseForFreshHash(): void
    {
        $password = Password::fromPlainPassword('password123', 12);

        $this->assertFalse($password->needsRehash());
    }

    public function testNeedsRehashReturnsTrueForWeakerHash(): void
    {
        $hash = password_hash('password123', PASSWORD_BCRYPT, ['cost' => 4]);
        $password = Password::fromHash($hash);

        $this->assertTrue($password->needsRehash());
    }

    public function testToStringReturnsHash(): void
    {
        $password = Password::fromPlainPassword('password123');

        $this->assertStringStartsWith('$2y$', (string) $password);
    }
}