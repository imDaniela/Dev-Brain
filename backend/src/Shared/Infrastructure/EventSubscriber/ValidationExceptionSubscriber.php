<?php

namespace App\Shared\Infrastructure\EventSubscriber;

use App\Shared\Infrastructure\Exception\ValidationException;
use App\Shared\Infrastructure\Response\ApiResponse;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class ValidationExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if (!$exception instanceof ValidationException) {
            return;
        }

        $event->setResponse(
            ApiResponse::badRequest($exception->getMessage())
                ->setData(['errors' => $exception->getErrors()])
        );
    }
}