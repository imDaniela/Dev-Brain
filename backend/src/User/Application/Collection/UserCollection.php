<?php

namespace App\User\Application\Collection;

use App\User\Application\DTO\UserDTO;
use Doctrine\Common\Collections\ArrayCollection;

final class UserCollection extends ArrayCollection
{
    public static function fromArray(array $users): self
    {
        return new self($users);
    }

    public function toArray(): array
    {
        return iterator_to_array($this->getIterator());
    }
}