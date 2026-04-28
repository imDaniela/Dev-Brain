<?php

namespace App\Shared\Infrastructure\Request;

use App\Shared\Infrastructure\Exception\ValidationException;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\Request;

final class RequestArgumentResolver implements ValueResolverInterface
{
    public function __construct(
        private readonly ValidatorInterface $validator
    ) {}

    public function resolve(Request $httpRequest, ArgumentMetadata $argument): iterable
    {
        $type = $argument->getType();
        
        // Check if the argument type exists and is a subclass of our AbstractRequest
        if ($type === null || !class_exists($type) || !is_subclass_of($type, AbstractRequest::class)) {
            return [];
        }

        $request = new $type($httpRequest, $this->validator);
        
        // Automatically validate - throws ValidationException if invalid
        $request->validated();

        yield $request;
    }
}