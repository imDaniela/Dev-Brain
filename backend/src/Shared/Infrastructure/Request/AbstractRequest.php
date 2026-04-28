<?php

namespace App\Shared\Infrastructure\Request;

use App\Shared\Infrastructure\Exception\ValidationException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

abstract class AbstractRequest
{
    public function __construct(
        private readonly Request $request,
        private readonly ValidatorInterface $validator
    ) {}

    abstract public function toPayload(): array;

    abstract public function validate(): ConstraintViolationListInterface;

    protected function getRequest(): Request
    {
        return $this->request;
    }

    protected function getValidator(): ValidatorInterface
    {
        return $this->validator;
    }

    public function toConstraintViolationList(object $data): ConstraintViolationListInterface
    {
        return $this->validator->validate($data);
    }

    public function validated(): array
    {
        $errors = $this->validate();
        
        if ($errors->count() > 0) {
            $messages = [];
            foreach ($errors as $error) {
                $messages[] = $error->getMessage();
            }
            throw new ValidationException($messages);
        }
        
        return $this->toPayload();
    }
}