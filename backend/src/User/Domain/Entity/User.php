<?php

namespace App\User\Domain\Entity;

use App\User\Domain\ValueObject\Email;
use App\User\Domain\ValueObject\Password;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'users')]
final class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    public ?int $id = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    public ?string $username = null;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    public Email $email;

    #[ORM\Column(type: 'string', length: 255)]
    public Password $password;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    public readonly DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    public DateTimeImmutable $updatedAt;

    protected function __construct(
        ?int $id,
        ?string $username,
        Email $email,
        Password $password,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public static function create(
        Email $email,
        Password $password,
        ?string $username = null
    ): self {
        $now = new DateTimeImmutable();

        return new self(
            null,
            $username,
            $email,
            $password,
            $now,
            $now
        );
    }

    public static function reconstitute(
        int $id,
        ?string $username,
        Email $email,
        Password $password,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt
    ): self {
        return new self($id, $username, $email, $password, $createdAt, $updatedAt);
    }

    public function updatePassword(Password $newPassword): void
    {
        $this->password = $newPassword;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function updateEmail(Email $newEmail): void
    {
        $this->email = $newEmail;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function __toString(): string
    {
        return $this->email->value;
    }
}