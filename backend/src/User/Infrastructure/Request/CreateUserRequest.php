<?php

namespace App\User\Infrastructure\Request;

use App\Shared\Infrastructure\Request\AbstractRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CreateUserRequest extends AbstractRequest
{
    public function __construct(
        Request $request,
        ValidatorInterface $validator
    ) {
        parent::__construct($request, $validator);
    }

    public function getEmail(): string
    {
        $content = $this->getRequest()->toArray();
        return $content['email'] ?? '';
    }

    public function getPassword(): string
    {
        $content = $this->getRequest()->toArray();
        return $content['password'] ?? '';
    }

    public function toPayload(): array
    {
        return [
            'email' => $this->getEmail(),
            'password' => $this->getPassword(),
        ];
    }

    public function validate(): ConstraintViolationListInterface
    {
        echo "pepe";
        $errors = $this->getValidator()->validate(
            $this->getEmail(),
            [new NotBlank(), new Email()] 
        );

        $passwordErrors = $this->getValidator()->validate(
            $this->getPassword(),
            [new NotBlank(), new Length(min: 8)]
        );

        foreach ($passwordErrors as $violation) {
            $errors->add($violation);
        }

        return $errors;
    }
}