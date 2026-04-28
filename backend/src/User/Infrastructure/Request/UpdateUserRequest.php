<?php

namespace App\User\Infrastructure\Request;

use App\Shared\Infrastructure\Request\AbstractRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class UpdateUserRequest extends AbstractRequest
{
    public function __construct(
        Request $request,
        ValidatorInterface $validator
    ) {
        parent::__construct($request, $validator);
    }

    public function getId(): int
    {
        return (int) $this->getRequest()->attributes->get('id');
    }

    public function getEmail(): ?string
    {
        $content = $this->getRequest()->toArray();
        return $content['email'] ?? null;
    }

    public function getPassword(): ?string
    {
        $content = $this->getRequest()->toArray();
        return $content['password'] ?? null;
    }

    public function toPayload(): array
    {
        return [
            'id' => $this->getId(),
            'email' => $this->getEmail(),
            'password' => $this->getPassword(),
        ];
    }

    public function validate(): ConstraintViolationListInterface
    {
        $errors = new ConstraintViolationList();

        if ($this->getEmail() !== null) {
            $emailErrors = $this->getValidator()->validate(
                $this->getEmail(),
                new Email()
            );
            foreach ($emailErrors as $violation) {
                $errors->add($violation);
            }
        }

        if ($this->getPassword() !== null) {
            $passwordErrors = $this->getValidator()->validate(
                $this->getPassword(),
                new Length(min: 8)
            );
            foreach ($passwordErrors as $violation) {
                $errors->add($violation);
            }
        }

        return $errors;
    }
}