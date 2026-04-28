<?php

namespace Tests\User\Domain\ValueObject;

use App\User\Domain\ValueObject\Email;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class EmailTest extends TestCase
{
    public function testFromStringCreatesValidEmail(): void
    {
        $email = Email::fromString('test@example.com');

        $this->assertSame('test@example.com', $email->value);
    }

    public function testFromStringNormalizesEmail(): void
    {
        $email = Email::fromString('  Test@Example.COM  ');

        $this->assertSame('Test@Example.COM', $email->value);
    }

    public function testFromStringThrowsOnEmptyEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Email cannot be empty');

        Email::fromString('');
    }

    public function testFromStringThrowsOnWhitespaceOnly(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Email cannot be empty');

        Email::fromString('   ');
    }

    public function testFromStringThrowsOnInvalidFormat(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email format');

        Email::fromString('not-an-email');
    }

    public function testEqualsReturnsTrueForSameEmail(): void
    {
        $email1 = Email::fromString('test@example.com');
        $email2 = Email::fromString('test@example.com');

        $this->assertTrue($email1->equals($email2));
    }

    public function testEqualsReturnsFalseForDifferentEmail(): void
    {
        $email1 = Email::fromString('test1@example.com');
        $email2 = Email::fromString('test2@example.com');

        $this->assertFalse($email1->equals($email2));
    }

    public function testToString(): void
    {
        $email = Email::fromString('test@example.com');

        $this->assertSame('test@example.com', (string) $email);
    }
}